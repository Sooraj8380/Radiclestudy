<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\EnquiryDemoClass;
use App\Models\Faculty;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoClassController extends Controller
{
    /**
     * Display a listing of demo classes assigned to the faculty member.
     * Supports both 'list' and 'calendar' views with filtering.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->first();

        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Faculty profile not found.');
        }

        $today = Carbon::today()->format('Y-m-d');

        // Calculate Status Counts
        $statusCounts = [
            'all'       => EnquiryDemoClass::where('faculty_id', $faculty->id)->count(),
            'today'     => EnquiryDemoClass::where('faculty_id', $faculty->id)
                ->whereDate('demo_date', $today)
                ->count(),
            'upcoming'  => EnquiryDemoClass::where('faculty_id', $faculty->id)
                ->whereDate('demo_date', '>=', $today)
                ->where('status', 'scheduled')
                ->count(),
            'completed' => EnquiryDemoClass::where('faculty_id', $faculty->id)
                ->where('status', 'completed')
                ->count(),
            'cancelled' => EnquiryDemoClass::where('faculty_id', $faculty->id)
                ->where('status', 'cancelled')
                ->count(),
        ];

        // Query for List View
        $listQuery = EnquiryDemoClass::where('faculty_id', $faculty->id)
            ->with(['enquiry', 'creator']);

        // Filter: Status
        $currentStatus = $request->query('status');
        if ($currentStatus && $currentStatus !== 'all') {
            if ($currentStatus === 'upcoming') {
                $listQuery->whereDate('demo_date', '>=', $today)->where('status', 'scheduled');
            } elseif ($currentStatus === 'today') {
                $listQuery->whereDate('demo_date', $today);
            } else {
                $listQuery->where('status', $currentStatus);
            }
        }

        // Filter: Search Term
        if ($request->filled('search')) {
            $search = trim($request->query('search'));
            $listQuery->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                    ->orWhere('time_slot', 'like', "%{$search}%")
                    ->orWhere('meet_code', 'like', "%{$search}%")
                    ->orWhereHas('enquiry', function ($eq) use ($search) {
                        $eq->where('student_name', 'like', "%{$search}%")
                            ->orWhere('parent_name', 'like', "%{$search}%")
                            ->orWhere('enquiry_code', 'like', "%{$search}%")
                            ->orWhere('whatsapp_number', 'like', "%{$search}%");
                    });
            });
        }

        // Filter: Specific Date
        if ($request->filled('date')) {
            $listQuery->whereDate('demo_date', $request->query('date'));
        }

        // Ordering: If viewing upcoming or today, sort soonest first; otherwise newest first
        if (in_array($currentStatus, ['upcoming', 'today'])) {
            $listQuery->orderBy('demo_date', 'asc')->orderBy('start_time', 'asc');
        } else {
            $listQuery->orderBy('demo_date', 'desc')->orderBy('start_time', 'desc');
        }

        $demos = $listQuery->paginate(15)->withQueryString();

        // Prepare Calendar Events (all demos for this faculty)
        $allDemos = EnquiryDemoClass::where('faculty_id', $faculty->id)
            ->with('enquiry')
            ->get();

        $calendarEvents = $allDemos->map(function ($demo) {
            $dateStr = $demo->demo_date ? Carbon::parse($demo->demo_date)->format('Y-m-d') : null;
            $startTime = $demo->start_time;
            $endTime = $demo->end_time;

            if (empty($startTime) && !empty($demo->time_slot)) {
                $parts = explode('-', $demo->time_slot);
                $startTime = trim($parts[0] ?? '');
                $endTime = trim($parts[1] ?? '');
            }

            $startIso = null;
            $endIso = null;
            if ($dateStr) {
                if ($startTime && preg_match('/^\d{1,2}:\d{2}/', $startTime)) {
                    $startIso = Carbon::parse($dateStr . ' ' . $startTime)->toIso8601String();
                } else {
                    $startIso = $dateStr;
                }

                if ($endTime && preg_match('/^\d{1,2}:\d{2}/', $endTime)) {
                    $endIso = Carbon::parse($dateStr . ' ' . $endTime)->toIso8601String();
                }
            }

            $studentName = $demo->enquiry?->student_name ?? 'Student';
            $title = ($demo->subject ?: 'Demo Class') . ' - ' . $studentName;

            // Soft palette matching DreamsPOS design system
            $statusBg = match ($demo->status) {
                'completed' => '#d1fae5',
                'cancelled' => '#fee2e2',
                default     => '#dbeafe',
            };
            $statusBorder = match ($demo->status) {
                'completed' => '#10b981',
                'cancelled' => '#ef4444',
                default     => '#3b82f6',
            };
            $statusText = match ($demo->status) {
                'completed' => '#065f46',
                'cancelled' => '#991b1b',
                default     => '#1e40af',
            };

            return [
                'id'              => $demo->id,
                'title'           => $title,
                'start'           => $startIso,
                'end'             => $endIso,
                'allDay'          => empty($startTime),
                'backgroundColor' => $statusBg,
                'borderColor'     => $statusBorder,
                'textColor'       => $statusText,
                'className'       => 'demo-fc-event',
                'extendedProps'   => [
                    'id'             => $demo->id,
                    'subject'        => $demo->subject,
                    'curriculum'     => $demo->curriculum ?: ($demo->enquiry?->curriculum ?? 'N/A'),
                    'grade'          => $demo->grade ?: ($demo->enquiry?->grade ?? 'N/A'),
                    'student_name'   => $demo->enquiry?->student_name ?? 'Student',
                    'parent_name'    => $demo->enquiry?->parent_name ?? '',
                    'whatsapp'       => $demo->enquiry?->whatsapp_number ?? '',
                    'enquiry_code'   => $demo->enquiry?->enquiry_code ?? '',
                    'country'        => $demo->enquiry?->country ?? '',
                    'time_slot'      => $demo->time_slot ?? 'N/A',
                    'formatted_date' => $demo->demo_date ? Carbon::parse($demo->demo_date)->format('D, d M Y') : 'N/A',
                    'raw_date'       => $dateStr,
                    'meet_link'      => $demo->meet_link,
                    'meet_code'      => $demo->meet_code,
                    'status'         => $demo->status,
                    'notes'          => $demo->notes ?? '',
                ],
            ];
        });

        $activeView = $request->query('view', 'list');

        return view('faculty.demos.index', compact(
            'faculty',
            'demos',
            'statusCounts',
            'calendarEvents',
            'activeView'
        ));
    }

    /**
     * Join demo class with automatic faculty Google profile switching for auto-admission.
     */
    public function join($id)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->first();

        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Faculty profile not found.');
        }

        $demo = EnquiryDemoClass::where('faculty_id', $faculty->id)->findOrFail($id);

        if (empty($demo->meet_link)) {
            return back()->with('error', 'The Google Meet link for this demo class has not been generated yet.');
        }

        $url = $demo->meet_link;
        $facEmail = $faculty->user?->email ?: $faculty->email;

        if (!empty($facEmail) && filter_var(trim($facEmail), FILTER_VALIDATE_EMAIL)) {
            $sep = str_contains($url, '?') ? '&' : '?';
            $url .= $sep . 'authuser=' . urlencode(strtolower(trim($facEmail)));
        }

        return redirect()->away($url);
    }
}
