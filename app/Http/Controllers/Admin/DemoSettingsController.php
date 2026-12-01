<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;

class DemoSettingsController extends Controller
{
    /**
     * Show the Demo Booking Web Settings page.
     */
    public function index()
    {
        $daysAhead = (int) AppSetting::get('demo_booking_days_ahead', 5);
        $startTime = AppSetting::get('demo_booking_start_time', '07:00');
        $endTime = AppSetting::get('demo_booking_end_time', '22:30');

        return view('admin.settings.demo', compact('daysAhead', 'startTime', 'endTime'));
    }

    /**
     * Update the Demo Booking Web Settings.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'demo_booking_days_ahead'  => 'required|integer|min:1|max:60',
            'demo_booking_start_time' => 'required|date_format:H:i',
            'demo_booking_end_time'   => 'required|date_format:H:i|after:demo_booking_start_time',
        ], [
            'demo_booking_days_ahead.required'  => 'The dynamic days slot count is required.',
            'demo_booking_days_ahead.integer'   => 'The dynamic days slot count must be a valid whole number.',
            'demo_booking_days_ahead.min'       => 'Please specify at least 1 day.',
            'demo_booking_days_ahead.max'       => 'Maximum allowed horizon is 60 days.',
            'demo_booking_start_time.required'  => 'Daily booking start time is required.',
            'demo_booking_end_time.required'    => 'Daily booking end time is required.',
            'demo_booking_end_time.after'       => 'Daily booking end time must be after start time.',
        ]);

        AppSetting::set('demo_booking_days_ahead', (int) $validated['demo_booking_days_ahead'], 'demo');
        AppSetting::set('demo_booking_start_time', $validated['demo_booking_start_time'], 'demo');
        AppSetting::set('demo_booking_end_time', $validated['demo_booking_end_time'], 'demo');

        return redirect()->route('admin.settings.demo')
            ->with('success', "Demo Booking Settings updated successfully! Dynamic date picker will now display the coming {$validated['demo_booking_days_ahead']} days uniformly from {$validated['demo_booking_start_time']} to {$validated['demo_booking_end_time']}.");
    }
}

