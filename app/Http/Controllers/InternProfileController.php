<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Timesheet;
use App\Models\Supervisor;
use App\Models\Calendar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class InternProfileController extends Controller
{


    public function showProfile(Request $request)
    {
        $internId = Auth::guard('intern')->id();

        $selectedMonth = $request->input('month') ?? now()->format('Y-m');
        $order = $request->input('order', 'asc');
        $page = (int) $request->input('page', 1);
        $perPage = 6;

        $year = Carbon::parse($selectedMonth)->year;
        $month = Carbon::parse($selectedMonth)->month;

        // ✅ ดึงเดือนทั้งหมดที่ intern มีข้อมูล
        $months = Timesheet::where('intern_id', $internId)
            ->selectRaw('DATE_FORMAT(date, "%Y-%m") as month')
            ->distinct()
            ->orderBy('month', 'asc')
            ->pluck('month')
            ->toArray();

        // ✅ วันทั้งหมดในเดือนที่เลือก
        $start = Carbon::create($year, $month, 1);
        $end = $start->copy()->endOfMonth();
        $daysInMonth = [];
        while ($start->lte($end)) {
            $daysInMonth[] = $start->copy();
            $start->addDay();
        }

        // ✅ ดึงโปรแกรมล่าสุดและ HR ที่ intern สังกัด
        $application = Application::where('intern_id', $internId)
            ->latest()
            ->first();

        $applicationSuccess = Application::where('intern_id', $internId)
            ->where('status', 'success')
            ->latest()
            ->first();

        $hrId = $applicationSuccess?->program?->hr_account_id;

        // ✅ ดึงวันหยุดจาก calendars (Holiday, Weekend เท่านั้น)
        $calendarDays = Calendar::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('hr_account_id', $hrId)
            ->whereIn('type', ['Holiday', 'Weekend'])
            ->get()
            ->mapWithKeys(fn($c) => [Carbon::parse($c->date)->toDateString() => $c]);

        // ✅ ดึง timesheets เฉพาะเดือนนี้
        $timesheets = Timesheet::where('intern_id', $internId)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date', $order)
            ->get()
            ->keyBy(fn($t) => Carbon::parse($t->date)->toDateString());

        // ✅ รวมข้อมูล per day
        $attendanceRecords = [];
        foreach ($daysInMonth as $day) {
            $date = $day->toDateString();

            $attendanceRecords[] = [
                'date' => $date,
                'check_in' => $timesheets[$date]->check_in ?? null,
                'check_out' => $timesheets[$date]->check_out ?? null,
                'work_type' => $timesheets[$date]->work_type ?? null,
                'calendar_type' => $calendarDays[$date]->type ?? null,
            ];
        }

        // ✅ Manual pagination
        $totalRecords = count($attendanceRecords);
        $totalPages = ceil($totalRecords / $perPage);
        $attendanceRecords = array_slice($attendanceRecords, ($page - 1) * $perPage, $perPage);

        // ✅ คำนวณสถิติจาก timesheets ทั้งหมด
        $allTimesheets = Timesheet::where('intern_id', $internId)->get();
        $totalAttendance = $allTimesheets->count();
        $avgTimeIn = $allTimesheets->avg(fn($t) => strtotime($t->check_in));
        $avgTimeOut = $allTimesheets->avg(fn($t) => strtotime($t->check_out));
        $avgTimeInFormatted = $avgTimeIn ? date('H:i', $avgTimeIn) : '-';
        $avgTimeOutFormatted = $avgTimeOut ? date('H:i', $avgTimeOut) : '-';

        // ✅ ดึง supervisor
        $supervisor = Supervisor::where('intern_id', $internId)->first();

        $fullNameSupervisor = null;
        if ($supervisor) {
            $fullNameSupervisor = $supervisor->first_name . ' ' . Str::substr($supervisor->last_name, 0, 1) . '.';
        }


        return view('intern.dashboard_after_approve.intern_profile', compact(
            'application',
            'applicationSuccess',
            'supervisor',
            'fullNameSupervisor',
            'months',
            'selectedMonth',
            'order',
            'page',
            'perPage',
            'totalPages',
            'attendanceRecords',
            'totalAttendance',
            'avgTimeInFormatted',
            'avgTimeOutFormatted'
        ));
    }






    public function showEditProfile()
    {
        $internId = Auth::guard('intern')->id();
        $application = Application::where('intern_id', $internId)->latest()->first();

        return view('intern.dashboard_after_approve.edit_profile', compact('application'));
    }

    public function update(Request $request)
    {
        $intern = Auth::guard('intern')->user();

        $request->validate([
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'email'         => 'required|email|unique:interns,email,' . $intern->id,
            'phone_number'  => 'required|string|max:20',
            'avatar'        => 'nullable|image|max:10240', // 10MB
        ]);

        // ลบรูปเก่า (ถ้ามี) แล้วอัปโหลดใหม่
        if ($request->hasFile('avatar')) {
            if ($intern->avatar_url && str_starts_with($intern->avatar_url, '/storage/')) {
                $oldPath = str_replace('/storage/', 'public/', $intern->avatar_url);
                if (Storage::exists($oldPath)) {
                    Storage::delete($oldPath);
                }
            }

            $avatarPath = $request->file('avatar')->store('public/avatars');
            $intern->avatar_url = Storage::url($avatarPath); // -> /storage/avatars/xxx.jpg
        }

        $intern->first_name = $request->first_name;
        $intern->last_name = $request->last_name;
        $intern->email = $request->email;
        $intern->phone_number = $request->phone_number;
        $intern->save();

        return redirect()->route('intern.edit_profile.show')->with('success', 'Profile updated successfully.');
    }


    public function destroy()
    {
        $intern = Auth::guard('intern')->user();

        Auth::guard('intern')->logout();
        $intern->delete();

        return redirect('/intern')->with('success', 'Your account has been deleted.');
    }
}
