<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date ?? today()->toDateString();
        $attendances = Attendance::with('member')
            ->whereDate('check_in', $date)
            ->latest()
            ->get();

        $members = Member::where('status', 'active')->orderBy('name')->get();
        $presentToday = Attendance::whereDate('check_in', $date)->count();

        return view('attendance.index', compact('attendances', 'members', 'date', 'presentToday'));
    }

    public function checkIn(Request $request)
    {
        $request->validate(['member_id' => 'required|exists:members,id']);

        $existing = Attendance::where('member_id', $request->member_id)
            ->whereDate('check_in', today())
            ->whereNull('check_out')
            ->first();

        if ($existing) {
            return back()->with('error', 'Member is already checked in!');
        }

        Attendance::create([
            'member_id' => $request->member_id,
            'check_in' => now()->setTimezone('Asia/Kolkata'),
            'date' => now()->toDateString() // ✅ ADD THIS
        ]);

        return back()->with('success', 'Check-in recorded!');
    }

    public function checkOut($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->update(['check_out' => now()->setTimezone('Asia/Kolkata')]);
        return back()->with('success', 'Check-out recorded!');
    }

    public function report(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year ?? now()->year;

        $attendances = Attendance::with('member')
            ->whereMonth('check_in', $month)
            ->whereYear('check_in', $year)
            ->get()
            ->groupBy(fn($a) => $a->check_in->toDateString());

        $totalVisits  = Attendance::whereMonth('check_in', $month)->whereYear('check_in', $year)->count();
        $uniqueMembers = Attendance::whereMonth('check_in', $month)->whereYear('check_in', $year)->distinct('member_id')->count();

        return view('attendance.report', compact('attendances', 'month', 'year', 'totalVisits', 'uniqueMembers'));
    }

    public function memberAttendance(Member $member)
    {
        $attendances = $member->attendances()->latest()->paginate(30);
        $totalVisits = $member->attendances()->count();
        $thisMonth   = $member->attendances()->whereMonth('check_in', now()->month)->count();

        return view('attendance.member', compact('member', 'attendances', 'totalVisits', 'thisMonth'));
    }
}