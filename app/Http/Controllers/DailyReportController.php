<?php

namespace App\Http\Controllers;


use App\Models\Application;
use App\Models\DailyReport;
use App\Models\Timesheet;
use App\Models\DailyReportFile;
use App\Models\FeedbackReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;


class DailyReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    private function makeFakePagination($items, $pageName)
    {
        $currentPage = request($pageName, 1);
        $total = $items->count();

        //  ใช้ per_page ของแต่ละแท็บ เช่น morning_per_page
        $perPageInput = request(str_replace('_page', '_per_page', $pageName));
        $perPage = ($perPageInput === 'all') ? $total : (int) ($perPageInput ?: 10);

        return new LengthAwarePaginator(
            $items->forPage($currentPage, $perPage),
            $total,
            $perPage,
            $currentPage,
            ['pageName' => $pageName, 'path' => request()->url(), 'query' => request()->query()]
        );
    }


    public function index()
    {
        $intern = Auth::guard('intern')->user();
        $application = Application::with('program')
            ->where('intern_id', $intern->id)
            ->where('status', 'success')
            ->latest()
            ->first();

        $positionTitle = $application?->program?->title ?? 'Intern';

        //feedback
        $feedbackWeek1 = FeedbackReport::where('intern_id', $intern->id)
            ->where('application_id', $application->id)
            ->where('feedback_type', 'week_1')
            ->first();

        $feedbackMonth1 = FeedbackReport::where('intern_id', $intern->id)
            ->where('application_id', $application->id)
            ->where('feedback_type', 'month_1')
            ->first();

        $feedbackStatusWeek = $feedbackWeek1->status ?? 'in_progress';
        $feedbackStatusMonth = $feedbackMonth1->status ?? 'in_progress';

        $weekFeedback = FeedbackReport::where('intern_id', $intern->id)
            ->where('application_id', $application->id)
            ->where('feedback_type', 'week_1')
            ->first();

        $monthFeedback = FeedbackReport::where('intern_id', $intern->id)
            ->where('application_id', $application->id)
            ->where('feedback_type', 'month_1')
            ->first();

        //  แยกตัวแปร month เดียว (หน้า Allowance Report) และหลายเดือน (หน้า Calculate Allowance)
        $selectedMonth = request('month') ?? now()->format('Y-m');
        $monthObj = \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth);

        //  ถ้าไม่ได้เลือกอะไรเลย ให้ถือว่าเลือกทั้งหมด (แสดงทุกเดือน)
        $selectedMonths = request()->input('months');
        if (!$selectedMonths || count($selectedMonths) === 0) {
            $selectedMonths = Timesheet::where('intern_id', $intern->id)
                ->selectRaw("DATE_FORMAT(date, '%Y-%m') as month_key")
                ->groupBy('month_key')
                ->pluck('month_key')
                ->toArray();
        }

        //  Monthly summary ทั้งหมด (ใช้ใน dropdown / filter)
        $monthlySummaries = Timesheet::selectRaw("DATE_FORMAT(date, '%Y-%m') as month_key, DATE_FORMAT(date, '%M %Y') as month_label, COUNT(*) as work_days, SUM(CASE WHEN work_type = 'onsite' THEN 150 ELSE 80 END) as total_allowance")
            ->where('intern_id', $intern->id)
            ->groupBy('month_key', 'month_label')
            ->orderByDesc('month_key')
            ->get();

        $sortField = request('sort', 'month'); // 'month' หรือ 'amount'
        $sortDirection = request('direction', 'asc'); // 'asc' หรือ 'desc'

        //  filter เฉพาะเดือนที่เลือกใน Calculate Allowance
        $filteredSummaries = $monthlySummaries
            ->filter(function ($item) use ($selectedMonths) {
                return empty($selectedMonths) || in_array($item->month_key, $selectedMonths);
            });

        //  เรียงลำดับ
        if ($sortField === 'month') {
            $filteredSummaries = $sortDirection === 'asc'
                ? $filteredSummaries->sortBy('month_key')
                : $filteredSummaries->sortByDesc('month_key');
        } elseif ($sortField === 'amount') {
            $filteredSummaries = $sortDirection === 'asc'
                ? $filteredSummaries->sortBy('total_allowance')
                : $filteredSummaries->sortByDesc('total_allowance');
        }

        // Daily Reports (3 tabs)
        $reportTypes = ['morning', 'before_lunch', 'evening'];
        $dailyReports = [];
        foreach ($reportTypes as $type) {
            $perPageRaw = request($type . '_per_page', 6);
            $perPage = $perPageRaw === 'all' ? null : (int) $perPageRaw;
            $page = request($type . '_page', 1);

            $query = DailyReport::with('files')
                ->where('intern_id', $intern->id)
                ->where('report_time', $type)
                ->latest();

            $dailyReports[$type] = $perPage
                ? $query->paginate($perPage, ['*'], $type . '_page', $page)
                : $this->makeFakePagination($query->get(), $type . '_page');
        }

        // Timesheet queries by type (เฉพาะเดือนเดียวสำหรับหน้า Allowance Report)
        $types = ['office' => 'onsite', 'wfh' => 'remote'];
        $timesheets = [];
        foreach ($types as $key => $value) {
            $perPageRaw = request($key . '_per_page', 6);
            $perPage = $perPageRaw === 'all' ? null : (int) $perPageRaw;
            $page = request($key . '_page', 1);

            $query = Timesheet::where('intern_id', $intern->id)
                ->where('work_type', $value)
                ->whereYear('date', $monthObj->year)
                ->whereMonth('date', $monthObj->month)
                ->orderBy('date');

            $timesheets[$key] = $perPage
                ? $query->paginate($perPage, ['*'], $key . '_page', $page)
                : $this->makeFakePagination($query->get(), $key . '_page');
        }

        // All Timesheets (เฉพาะเดือนเดียวสำหรับหน้า Allowance Report)
        $allPerPageRaw = request('all_per_page', 6);
        $allPerPage = $allPerPageRaw === 'all' ? null : (int) $allPerPageRaw;
        $allPage = request('all_page', 1);

        $allQuery = Timesheet::where('intern_id', $intern->id)
            ->whereYear('date', $monthObj->year)
            ->whereMonth('date', $monthObj->month)
            ->orderBy('date');

        $allSheets = $allQuery->get();
        $allTimesheets = $allPerPage
            ? $allQuery->paginate($allPerPage, ['*'], 'all_page', $allPage)
            : $this->makeFakePagination($allSheets, 'all_page');

        //  ใช้ในหน้า Allowance Report (เลือกได้แค่ 1 เดือน)
        $allowanceOnsiteCount = Timesheet::where('intern_id', $intern->id)
            ->where('work_type', 'onsite')
            ->whereYear('date', $monthObj->year)
            ->whereMonth('date', $monthObj->month)
            ->count();

        $allowanceRemoteCount = Timesheet::where('intern_id', $intern->id)
            ->where('work_type', 'remote')
            ->whereYear('date', $monthObj->year)
            ->whereMonth('date', $monthObj->month)
            ->count();

        $allowanceTotalDays = $allowanceOnsiteCount + $allowanceRemoteCount;


        //  ใช้ในหน้า Calculate Allowance (เลือกได้หลายเดือน หรือทั้งหมด)
        if (count($selectedMonths) > 0) {
            $calculateOnsiteCount = Timesheet::where('intern_id', $intern->id)
                ->where('work_type', 'onsite')
                ->whereIn(DB::raw("DATE_FORMAT(date, '%Y-%m')"), $selectedMonths)
                ->count();

            $calculateRemoteCount = Timesheet::where('intern_id', $intern->id)
                ->where('work_type', 'remote')
                ->whereIn(DB::raw("DATE_FORMAT(date, '%Y-%m')"), $selectedMonths)
                ->count();
        } else {
            //  ไม่เลือกเดือน → ดึงทุกเดือน
            $calculateOnsiteCount = Timesheet::where('intern_id', $intern->id)
                ->where('work_type', 'onsite')
                ->count();

            $calculateRemoteCount = Timesheet::where('intern_id', $intern->id)
                ->where('work_type', 'remote')
                ->count();
        }

        $calculateTotalDays = $calculateOnsiteCount + $calculateRemoteCount;


        return view('intern.dashboard_after_approve.home_page_onboard_report', [
            'intern' => $intern,
            'application' => $application,
            'positionTitle' => $positionTitle,

            // Daily reports
            'morningReports' => $dailyReports['morning'],
            'morningPage' => $dailyReports['morning']->currentPage(),
            'morningTotalPages' => $dailyReports['morning']->lastPage(),
            'morningPerPage' => request('morning_per_page', 6),

            'beforeLunchReports' => $dailyReports['before_lunch'],
            'beforeLunchPage' => $dailyReports['before_lunch']->currentPage(),
            'beforeLunchTotalPages' => $dailyReports['before_lunch']->lastPage(),
            'beforeLunchPerPage' => request('before_lunch_per_page', 6),

            'eveningReports' => $dailyReports['evening'],
            'eveningPage' => $dailyReports['evening']->currentPage(),
            'eveningTotalPages' => $dailyReports['evening']->lastPage(),
            'eveningPerPage' => request('evening_per_page', 6),

            // Timesheets
            'officeTimesheets' => $timesheets['office'],
            'officePage' => $timesheets['office']->currentPage(),
            'officeTotalPages' => $timesheets['office']->lastPage(),
            'officePerPage' => request('office_per_page', 6),

            'wfhTimesheets' => $timesheets['wfh'],
            'wfhPage' => $timesheets['wfh']->currentPage(),
            'wfhTotalPages' => $timesheets['wfh']->lastPage(),
            'wfhPerPage' => request('wfh_per_page', 6),

            'allTimesheets' => $allTimesheets,
            'allPage' => $allTimesheets->currentPage(),
            'allTotalPages' => $allTimesheets->lastPage(),
            'allPerPage' => $allPerPageRaw,
            'allSheets' => $allSheets,

            // Summary
            // Allowance Report
            'allowanceOnsiteCount' => $allowanceOnsiteCount,
            'allowanceRemoteCount' => $allowanceRemoteCount,
            'allowanceTotalDays' => $allowanceTotalDays,

            // Calculate Allowance
            'calculateOnsiteCount' => $calculateOnsiteCount,
            'calculateRemoteCount' => $calculateRemoteCount,
            'calculateTotalDays' => $calculateTotalDays,

            'monthlySummaries' => $monthlySummaries,
            'filteredSummaries' => $filteredSummaries,
            'selectedMonths' => $selectedMonths,
            'selectedMonth' => $selectedMonth,
            'monthObj' => $monthObj,

            //feedback
            'feedbackStatusWeek' => $feedbackStatusWeek,
            'feedbackStatusMonth' => $feedbackStatusMonth,
            'weekFeedback' => $weekFeedback,
            'monthFeedback' => $monthFeedback,
        ]);
    }







    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'note' => 'nullable|string',
            'files.*' => 'nullable|file|max:10240', // 10MB
        ]);

        $internId = auth()->guard('intern')->id();

        $application = Application::where('intern_id', $internId)
            ->where('status', 'success')
            ->latest()
            ->first();

        if (!$application) {
            return back()->withErrors(['error' => 'No approved application found.']);
        }

        //  ถ้าเป็นการแก้ไข
        if ($request->filled('report_id')) {
            $report = DailyReport::where('id', $request->report_id)
                ->where('intern_id', $internId)
                ->firstOrFail();

            $report->update([
                'note' => $request->note,
            ]);

            //  ถ้ามีไฟล์แนบใหม่
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $uploaded) {
                    $path = $uploaded->store('daily_reports', 'public');
                    $report->files()->create([
                        'file_path' => $path,
                        'file_name' => $uploaded->getClientOriginalName(),
                    ]);
                }
            }

            return back()->with('success', 'Daily report updated successfully.');
        }

        //  ถ้าเป็นการเพิ่มใหม่
        $report = DailyReport::create([
            'intern_id' => $internId,
            'application_id' => $application->id,
            'title' => $request->title,
            'note' => $request->note,
            'report_time' => match ($request->title) {
                'Morning Report' => 'morning',
                'Before Lunch Report' => 'before_lunch',
                'Evening Report' => 'evening',
                default => 'morning',
            },
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $uploaded) {
                $path = $uploaded->store('daily_reports', 'public');
                $report->files()->create([
                    'file_path' => $path,
                    'file_name' => $uploaded->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Daily report submitted successfully.');
    }


    public function getFiles(DailyReport $report)
    {
        return $report->files->map(function ($file) {
            $bytes = Storage::disk('public')->size($file->file_path);

            return [
                'original_file_name' => $file->file_name,
                'file_path' => $file->file_path,
                'file_size_bytes' => $bytes, //  ส่งขนาดเป็น byte มาด้วย
            ];
        });
    }




    /**
     * Display the specified resource.
     */
    // public function show(Request $request)
    // {
    //     $intern = Auth::guard('intern')->user();
    //     $application = Application::where('intern_id', $intern)->latest()->first();

    //     return view('intern.dashboard_after_approve.home_page_onboard_report', compact('application', 'intern'));
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DailyReport $report)
    {
        $internId = auth()->guard('intern')->id();

        if ($report->intern_id !== $internId) {
            abort(403);
        }

        // ลบไฟล์แนบ
        foreach ($report->files as $file) {
            Storage::disk('public')->delete($file->file_path);
            $file->delete();
        }

        $report->delete();

        return redirect()->back()->with('success', 'Report deleted successfully.');
    }
}
