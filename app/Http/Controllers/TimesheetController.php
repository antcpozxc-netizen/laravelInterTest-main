<?php

namespace App\Http\Controllers;

use App\Models\Timesheet;
use App\Models\Calendar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TimesheetController extends Controller
{
    /**
     * แสดงรายการลงเวลาของ intern
     */
    public function index()
    {
        $timesheets = Timesheet::where('intern_id', auth('intern')->id())
            ->orderBy('date', 'desc')
            ->get();

        return view('intern.timesheets.index', compact('timesheets'));
    }

    /**
     * แสดงฟอร์มลงเวลา (สำหรับวันใหม่)
     */
    public function create()
    {
        return view('intern.timesheets.create');
    }

    /**
     * บันทึกเวลาเข้า/ออก
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'check_in' => 'required|date_format:H:i',
            'check_out' => 'required|date_format:H:i|after:check_in',
            'work_type' => 'required|in:onsite,remote',
            'comment' => 'nullable|string',
        ]);

        Timesheet::create([
            'intern_id' => auth('intern')->id(),
            'date' => $request->date,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'work_type' => $request->work_type,
            'comment' => $request->comment,
        ]);

        return redirect()->route('intern.timesheets.index')->with('success', 'บันทึกเวลาสำเร็จ');
    }

    /**
     * แสดงรายละเอียดวันทำงาน
     */
    // public function show($id)
    // {
    //     $internId = Auth::guard('intern')->id();
    //     $selectedMonth = $request->input('month', now()->format('Y-m'));

    //     $month = Carbon::parse($selectedMonth)->month;
    //     $year = Carbon::parse($selectedMonth)->year;

    //     // วันทั้งหมดในเดือน
    //     $daysInMonth = Carbon::create($year, $month)->daysInMonth;
    //     $dates = collect();
    //     for ($i = 1; $i <= $daysInMonth; $i++) {
    //         $dates->push(Carbon::create($year, $month, $i)->toDateString());
    //     }

    //     // ดึง hr_id ที่ intern สังกัด
    //     $hrIds = DB::table('applications')
    //         ->join('intern_programs', 'applications.program_id', '=', 'intern_programs.id')
    //         ->where('applications.intern_id', $internId)
    //         ->pluck('intern_programs.hr_account_id');

    //     // ดึง calendar
    //     $calendar = Calendar::whereIn('hr_account_id', $hrIds)
    //         ->whereMonth('date', $month)
    //         ->whereYear('date', $year)
    //         ->get()
    //         ->keyBy('date');

    //     // ดึง timesheet
    //     $timesheets = Timesheet::where('intern_id', $internId)
    //         ->whereMonth('date', $month)
    //         ->whereYear('date', $year)
    //         ->get()
    //         ->keyBy('date');

    //     return view('intern.dashboard_after_approve.home_page_onboard_time_sheet', compact('dates', 'calendar', 'timesheets', 'selectedMonth'));
    // }

    /**
     * แสดงฟอร์มแก้ไขเวลา
     */
    public function edit($id)
    {
        $timesheet = Timesheet::where('id', $id)
            ->where('intern_id', auth('intern')->id())
            ->firstOrFail();

        return view('intern.timesheets.edit', compact('timesheet'));
    }

    /**
     * อัปเดตข้อมูลเวลา
     */
    public function update(Request $request, $id)
    {
        $timesheet = Timesheet::where('id', $id)
            ->where('intern_id', auth('intern')->id())
            ->firstOrFail();

        $request->validate([
            'date' => 'required|date',
            'check_in' => 'required|date_format:H:i',
            'check_out' => 'required|date_format:H:i|after:check_in',
            'work_type' => 'required|in:onsite,remote',
            'comment' => 'nullable|string',
        ]);

        $timesheet->update($request->only([
            'date',
            'check_in',
            'check_out',
            'work_type',
            'comment',
        ]));

        return redirect()->route('intern.timesheets.index')->with('success', 'อัปเดตเวลาเรียบร้อย');
    }

    /**
     * ลบข้อมูลการลงเวลา
     */
    public function destroy($id)
    {
        $timesheet = Timesheet::where('id', $id)
            ->where('intern_id', auth('intern')->id())
            ->firstOrFail();

        $timesheet->delete();

        return redirect()->route('intern.timesheets.index')->with('success', 'ลบข้อมูลเวลาแล้ว');
    }


    public function internTimesheet(Request $request)
    {
        $internId = Auth::guard('intern')->id();
        $selectedMonth = $request->input('month', now()->format('Y-m'));
        $page = (int) $request->input('page', 1);
        $perPage = (int) $request->input('per_page', 6);

        $month = Carbon::parse($selectedMonth)->month;
        $year = Carbon::parse($selectedMonth)->year;

        // วันทั้งหมดในเดือน
        $daysInMonth = Carbon::create($year, $month)->daysInMonth;
        $allDates = collect();
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $allDates->push(Carbon::create($year, $month, $i)->toDateString());
        }

        $totalPages = ceil($allDates->count() / $perPage);
        $dates = $allDates->forPage($page, $perPage);

        // หา hr_ids
        $hrIds = DB::table('applications')
            ->join('intern_programs', 'applications.program_id', '=', 'intern_programs.id')
            ->where('applications.intern_id', $internId)
            ->pluck('intern_programs.hr_account_id');

        // calendars
        $calendar = Calendar::whereIn('hr_account_id', $hrIds)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get()
            ->keyBy('date');

        // timesheets
        $timesheets = Timesheet::where('intern_id', $internId)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get()
            ->keyBy('date');

        return view('intern.dashboard_after_approve.home_page_onboard_time_sheet', compact(
            'dates',
            'calendar',
            'timesheets',
            'selectedMonth',
            'page',
            'perPage',
            'totalPages'
        ));
    }


    public function submitTimesheet(Request $request)
    {
        $internId = Auth::guard('intern')->id();

        foreach ($request->input('selected_dates', []) as $date) {
            Timesheet::updateOrCreate(
                ['intern_id' => $internId, 'date' => $date],
                [
                    'check_in' => $request->check_in[$date] ?? '00:00',
                    'check_out' => $request->check_out[$date] ?? '00:00',
                    'comment' => $request->comment[$date] ?? '',
                    'work_type' => $request->work_type[$date] ?? 'Office',
                ]
            );
        }

        return redirect()
            ->route('intern.attendance', [
                'per_page' => $request->input('per_page', 6), // ถ้าไม่มีให้ fallback เป็น 6
                'page' => 1 // กลับไปหน้าแรกหรือจะใช้ $request->input('page') ก็ได้
            ])
            ->with('success', 'Timesheet saved.');
    }
}
