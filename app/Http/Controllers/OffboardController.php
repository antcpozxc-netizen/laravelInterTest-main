<?php

namespace App\Http\Controllers;

use App\Models\Offboard;
use App\Models\Application;
use App\Notifications\OffboardVerifyAllowance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OffboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $internId = Auth::guard('intern')->id();

        $application = Application::where('intern_id', $internId)
            ->where('status', 'success')
            ->latest()
            ->first();

        $positionTitle = $application?->program?->title ?? 'Intern';

        $offboard = Offboard::where('intern_id', $internId)->latest()->first();

        // คำนวณจำนวนวันทำงานแต่ละประเภท
        $timesheets = DB::table('timesheets')
            ->where('intern_id', $internId)
            ->select('work_type', DB::raw('count(*) as count'))
            ->groupBy('work_type')
            ->pluck('count', 'work_type')
            ->toArray();

        $wfoDays = $timesheets['onsite'] ?? 0;
        $wfhDays = $timesheets['remote'] ?? 0;

        $wfoRate = 150;
        $wfhRate = 80;

        $totalWfoPay = $wfoDays * $wfoRate;
        $totalWfhPay = $wfhDays * $wfhRate;
        $totalPay = $totalWfoPay + $totalWfhPay;

        // ✅ ดึงข้อมูลรายเดือนจาก timesheets โดยใช้ month_key และ format label ที่ PHP
        $monthlySummaries = DB::table('timesheets')
            ->where('intern_id', $internId)
            ->selectRaw("DATE_FORMAT(date, '%Y-%m') as month_key")
            ->selectRaw("SUM(CASE WHEN work_type = 'onsite' THEN $wfoRate ELSE 0 END) as wfo")
            ->selectRaw("SUM(CASE WHEN work_type = 'remote' THEN $wfhRate ELSE 0 END) as wfh")
            ->selectRaw("SUM(CASE WHEN work_type = 'onsite' THEN 1 ELSE 0 END) as wfo_days")
            ->selectRaw("SUM(CASE WHEN work_type = 'remote' THEN 1 ELSE 0 END) as wfh_days")
            ->selectRaw("COUNT(*) as total_days")
            ->selectRaw("SUM(CASE WHEN work_type = 'onsite' THEN $wfoRate WHEN work_type = 'remote' THEN $wfhRate ELSE 0 END) as total_pay")
            ->groupBy(DB::raw("DATE_FORMAT(date, '%Y-%m')"))
            ->orderBy(DB::raw("DATE_FORMAT(date, '%Y-%m')"))
            ->get();

        // ✅ คำนวณ label ด้วย Carbon ที่ PHP
        $summaryPerMonth = $monthlySummaries->map(function ($row) {
            $row = (array) $row;
            $row['label'] = \Carbon\Carbon::createFromFormat('Y-m', $row['month_key'])->format('F Y');
            return $row;
        })->toArray();

        // ✅ สรุปยอดรวม
        $totalWFO = array_sum(array_column($summaryPerMonth, 'wfo'));
        $totalWFH = array_sum(array_column($summaryPerMonth, 'wfh'));
        $totalWFOdays = array_sum(array_column($summaryPerMonth, 'wfo_days'));
        $totalWFHdays = array_sum(array_column($summaryPerMonth, 'wfh_days'));
        $totalDays = array_sum(array_column($summaryPerMonth, 'total_days'));
        $totalPay = array_sum(array_column($summaryPerMonth, 'total_pay'));

        // ตรวจสอบขั้นตอน
        $currentStep = 1;
        if ($offboard) {
            if ($offboard->internship_certification_file !== null) {
                $currentStep = 6;
            } elseif ($offboard->required_doc2_accept === 'yes') {
                $currentStep = 5;
            } elseif ($offboard->required_doc1_accept === 'yes' || $offboard->required_doc2_accept === 'yes') {
                $currentStep = 4;
            } elseif ($offboard->verify_allowances === 'confirmed') {
                $currentStep = 3;
            } elseif ($offboard->privacy_policy_accept === 'yes') {
                $currentStep = 2;
            } elseif ($offboard->video_testimonial) {
                $currentStep = 1;
            }
        }

        return view('intern.dashboard_after_approve.home_page_onboard_offboard', compact(
            'offboard',
            'currentStep',
            'positionTitle',
            'wfoDays',
            'wfhDays',
            'totalWfoPay',
            'totalWfhPay',
            'totalPay',
            'summaryPerMonth',
            'totalWFO',
            'totalWFH',
            'totalWFOdays',
            'totalWFHdays',
            'totalDays'
        ));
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
        $step = $request->input('step');
        $internId = Auth::guard('intern')->id();
        $application = Application::where('intern_id', $internId)
            ->where('status', 'success')
            ->latest()
            ->first();

        if (!$application) {
            return response()->json(['message' => 'No application found.'], 404);
        }

        $offboard = Offboard::firstOrNew([
            'intern_id' => $internId,
            'application_id' => $application->id,
        ]);

        switch ($step) {
            case '1': // Video testimonial
                $request->validate([
                    'video_testimonial_file' => 'nullable|file|mimetypes:video/mp4|max:102400'
                ]);

                if ($request->hasFile('video_testimonial_file')) {
                    $path = $request->file('video_testimonial_file')->store('video_testimonials', 'public');
                    $offboard->video_testimonial = $path;
                }
                break;

            case '2': // Privacy Policy
                $request->validate([
                    'privacy_policy_accept' => 'required|in:yes'
                ]);
                $offboard->privacy_policy_accept = $request->privacy_policy_accept;
                break;

            case '3': // Verify Allowances
                $offboard->verify_allowances = 'confirmed';
                $intern = $offboard->application->intern;
                if ($offboard->application && $offboard->application->intern) {
                    $intern = $offboard->application->intern;
                    $intern->notify(new OffboardVerifyAllowance($offboard));
                }
                break;

            case '4': // Required Documents
                $request->validate([
                    'required_doc1_accept' => 'required|in:yes,no',
                    'required_doc2_accept' => 'required|in:yes,no',
                    'required_doc2_file' => 'nullable|file|mimes:pdf|max:10240',
                ]);
                $offboard->required_doc1_accept = $request->required_doc1_accept;
                $offboard->required_doc2_accept = $request->required_doc2_accept;

                if ($request->hasFile('required_doc2_file')) {
                    $file = $request->file('required_doc2_file');
                    $filePath = $file->store('assessment_forms', 'public');

                    $offboard->required_doc2_file = $filePath;
                    $offboard->required_doc2_filename = $file->getClientOriginalName(); // <== ชื่อไฟล์จริง
                }

                break;

            default:
                return response()->json(['message' => 'Invalid step.'], 400);
        }

        $offboard->intern_id = $internId;
        $offboard->application_id = $application->id;
        $offboard->save();

        return response()->json(['message' => 'Step ' . $step . ' saved successfully.']);
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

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
    public function destroy(string $id)
    {
        //
    }
}
