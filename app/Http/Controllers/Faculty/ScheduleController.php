<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Faculty;
use App\Models\TuitionSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    /**
     * Display the faculty member's timing & class schedule calendar.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $faculty = Faculty::with(['user', 'batches.batchSchedules', 'tuitionSubjects.studentDetail', 'tuitionSubjects.tuitionSchedules'])
            ->where('user_id', $user->id)
            ->first();

        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Faculty profile not found.');
        }

        $schedulesData = $faculty->getAllOccupiedSchedules();

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $timeSlots = Batch::getTimeSlots();
        $commonHours = Batch::getCommonHours();
        $overlapMap = $schedulesData['overlap_map'] ?? [];

        $batchesList = Batch::with(['batchSchedules', 'tuitionSubjects.studentDetail', 'googleMeetLink'])
            ->where('faculty_id', $faculty->id)
            ->where('status', '!=', 'cancelled')
            ->orderBy('id', 'desc')
            ->paginate(15, ['*'], 'batches_page')
            ->withQueryString();

        $allBatches = Batch::with(['batchSchedules', 'tuitionSubjects.studentDetail', 'googleMeetLink'])
            ->where('faculty_id', $faculty->id)
            ->where('status', '!=', 'cancelled')
            ->orderBy('id', 'desc')
            ->get();

        $individualTuitions = TuitionSubject::with(['studentDetail', 'tuitionSchedules', 'googleMeetLink'])
            ->where('faculty_id', $faculty->id)
            ->where('status', 'active')
            ->whereDoesntHave('batches')
            ->orderBy('id', 'desc')
            ->paginate(15, ['*'], 'tuitions_page')
            ->withQueryString();

        $allTuitions = TuitionSubject::with(['studentDetail', 'tuitionSchedules', 'googleMeetLink'])
            ->where('faculty_id', $faculty->id)
            ->where('status', 'active')
            ->whereDoesntHave('batches')
            ->orderBy('id', 'desc')
            ->get();

        $totalOngoingClasses = $batchesList->total() + $individualTuitions->total();
        $totalTeachingHours = count($schedulesData['list']);
        $batchTeachingHours = collect($schedulesData['list'])->where('type', 'batch')->count();
        $oneToOneTeachingHours = collect($schedulesData['list'])->where('type', 'one_to_one')->count();

        $availableSlots = is_array($faculty->available_slots) ? $faculty->available_slots : [];
        $totalAvailableHours = count($availableSlots);

        return view('faculty.schedule', compact(
            'faculty',
            'schedulesData',
            'days',
            'timeSlots',
            'commonHours',
            'overlapMap',
            'batchesList',
            'allBatches',
            'individualTuitions',
            'allTuitions',
            'totalOngoingClasses',
            'totalTeachingHours',
            'batchTeachingHours',
            'oneToOneTeachingHours',
            'availableSlots',
            'totalAvailableHours'
        ));
    }

    /**
     * Toggle or update single slot availability for logged-in faculty.
     */
    public function toggleSlotAvailability(Request $request)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'slot_key'  => 'required|string',
            'status'    => 'nullable|string|in:available,unavailable,toggle',
        ]);

        $slotKey = trim($validated['slot_key']);
        $desiredStatus = $validated['status'] ?? 'toggle';

        // Check if slot has an overlap conflict with active classes
        $parts = explode('_', $slotKey, 2);
        if (count($parts) === 2) {
            $day = $parts[0];
            $slot = $parts[1];
            $conflict = $faculty->hasScheduleConflict($day, $slot);
            if ($conflict && in_array($desiredStatus, ['available', 'toggle'])) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot mark as Available: Conflicts with {$conflict['title']} ({$conflict['time_slot']}).",
                ], 422);
            }
        }

        $currentSlots = is_array($faculty->available_slots) ? $faculty->available_slots : [];
        $isCurrentlyAvailable = in_array($slotKey, $currentSlots);

        if ($desiredStatus === 'available') {
            if (!$isCurrentlyAvailable) {
                $currentSlots[] = $slotKey;
            }
            $newStatus = 'available';
        } elseif ($desiredStatus === 'unavailable') {
            $currentSlots = array_values(array_filter($currentSlots, fn($s) => $s !== $slotKey));
            $newStatus = 'unavailable';
        } else {
            // Toggle
            if ($isCurrentlyAvailable) {
                $currentSlots = array_values(array_filter($currentSlots, fn($s) => $s !== $slotKey));
                $newStatus = 'unavailable';
            } else {
                $currentSlots[] = $slotKey;
                $newStatus = 'available';
            }
        }

        $currentSlots = array_values(array_unique($currentSlots));
        $faculty->available_slots = $currentSlots;
        $faculty->save();

        return response()->json([
            'success'         => true,
            'slot_key'        => $slotKey,
            'status'          => $newStatus,
            'total_available' => count($currentSlots),
            'message'         => $newStatus === 'available' ? 'Slot marked as Available.' : 'Slot marked as Unavailable.',
            'available_slots' => $currentSlots,
        ]);
    }

    /**
     * Bulk update availability slots for logged-in faculty.
     */
    public function updateBulkAvailability(Request $request)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'action' => 'required|string|in:mark_all,clear_all,set_slots',
            'slots'  => 'nullable|array',
            'slots.*' => 'string',
        ]);

        if ($validated['action'] === 'clear_all') {
            $faculty->available_slots = [];
        } elseif ($validated['action'] === 'set_slots') {
            $rawSlots = $validated['slots'] ?? [];
            $filteredSlots = [];
            foreach ($rawSlots as $sKey) {
                $parts = explode('_', $sKey, 2);
                if (count($parts) === 2) {
                    if (!$faculty->hasScheduleConflict($parts[0], $parts[1])) {
                        $filteredSlots[] = $sKey;
                    }
                } else {
                    $filteredSlots[] = $sKey;
                }
            }
            $faculty->available_slots = array_values(array_unique($filteredSlots));
        }

        $faculty->save();

        return response()->json([
            'success'         => true,
            'total_available' => count($faculty->available_slots ?? []),
            'available_slots' => $faculty->available_slots ?? [],
            'message'         => 'Availability schedule updated successfully.',
        ]);
    }
}
