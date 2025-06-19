<?php

namespace App\Http\Controllers;

use App\Models\InternProgram;
use App\Models\Application;
use App\Notifications\ApplicationStatusUpdated;
use App\Models\Intern;
use App\Models\OnboardingSchedule;
use App\Notifications\OnboardingConfirmed;
use App\Models\Supervisor;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class InternApplicationController extends Controller
{
    public function showHomePageBeforeLogin()
    {
        $intern = Auth::guard('intern')->user();
        $internId = $intern->id;
        $application = Application::where('intern_id', $internId)->latest()->first();

        return view('intern.dashboard_before_approve.home_page_dashboard_before_approve', compact('application', 'intern'));
    }
    //
    public function showDashboardBeforeApprove(Request $request)
    {
        $selected = $request->category;
        $search = $request->search;

        $programsQuery = InternProgram::where('status', 'open')
            ->when($selected, fn($q) => $q->where('category', $selected))
            ->when($search, fn($q) => $q->where('title', 'like', '%' . $search . '%'));

        //  paginate 5 รายการ
        $programs = InternProgram::where('status', 'open')
            ->when($selected, fn($q) => $q->where('category', $selected))
            ->when($search, fn($q) => $q->where('title', 'like', '%' . $search . '%'))
            ->paginate(5)
            ->withQueryString(); // สำคัญเพื่อรักษา filter

        //  groupBy เพื่อแสดงแบบ category
        $categories = $programs->groupBy('category');
        // $categoryTabs = InternProgram::where('status', 'open')->distinct('category')->pluck('category');
        $categoryTabs = InternProgram::where('status', 'open')->distinct('category')->pluck('category');
        $currentCategory = $selected;

        //  สถิติรวมทั้งหมด (ไม่เกี่ยวกับ filter)
        $totalPrograms = InternProgram::where('status', 'open')->count();
        $totalPositions = InternProgram::where('status', 'open')->sum('total_positions');
        $totalCategories = InternProgram::where('status', 'open')->distinct()->count('category');

        $allCategories = InternProgram::where('status', 'open')->distinct()->pluck('category');

        return view('intern.dashboard_before_approve.home_page_dashboard_before_approve_program', compact(
            'programs',
            'categories',
            'categoryTabs',
            'currentCategory',
            'allCategories',
            'selected',
            'search',
            'totalPrograms',
            'totalPositions',
            'totalCategories'
        ));
    }

    public function createWithAuth($programId)
    {
        $intern = Auth::guard('intern')->user();

        // ตรวจสอบว่า intern เคยสมัครโปรแกรมนี้หรือยัง
        $alreadyApplied = Application::where('intern_id', $intern->id)
            ->where('program_id', $programId)
            ->exists();

        if ($alreadyApplied) {
            return redirect()->back()->with('error', 'You have already applied to this program.');
        }

        $program = InternProgram::findOrFail($programId);

        return view('intern.dashboard_before_approve.home_page_dashboard_before_approve_internship', [
            'title' => $program->title,
            'category' => $program->category,
            'positions' => $program->total_positions,
            'currentCategory' => $program->category,
            'program' => $program,
            'intern' => $intern
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'program_id' => 'required|exists:intern_programs,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'internship_type' => 'required|in:onsite,remote,hybrid',
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'phone_number' => 'required',
            'resume_file' => 'required|file|mimes:pdf|max:10240',
            'portfolio_file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        // หรือตรวจสอบว่า intern มีหรือยัง
        $intern = Intern::firstOrCreate(
            ['email' => $request->email],
            [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone_number' => $request->phone_number,
                'provider' => 'local',
                'status' => 'guest',
            ]
        );

        //  สร้าง application_id แบบสุ่ม 9 ตัว
        do {
            $applicationId = str_pad(random_int(0, 999999999), 9, '0', STR_PAD_LEFT);
        } while (Application::where('application_id', $applicationId)->exists());

        //  บันทึกใบสมัคร
        $application = new Application();
        $application->intern_id = $intern->id;
        $application->program_id = $request->program_id;
        $application->start_date = $request->start_date;
        $application->end_date = $request->end_date;
        $application->internship_type = $request->internship_type;
        $application->resume_file = $request->file('resume_file')->store('resumes', 'public');
        $application->portfolio_file = $request->hasFile('portfolio_file')
            ? $request->file('portfolio_file')->store('portfolios', 'public')
            : null;
        $application->application_id = $applicationId;
        $application->submitted_at = now();
        $application->status = 'pending';
        $application->save();


        //  เพิ่ม Tasks อัตโนมัติหลังสร้าง Application
        $defaultTasks = ['skill_test', 'presentation', 'video', 'checklist', 'registration', 'document_from_university', 'acceptance_terms_form'];

        foreach ($defaultTasks as $taskName) {
            $application->tasks()->create([
                'task_name' => $taskName,
                'status' => 'pending',
                'due_date' => now()->addDays(7), // หรือกำหนดวันส่งตามต้องการ
            ]);
        }

        //  Redirect ไปหน้า success พร้อมส่ง application_id
        return redirect()->route('intern.application-auth.success', ['id' => $applicationId]);
    }

    public function success($id)
    {
        $application = Application::with('program', 'intern')->where('application_id', $id)->firstOrFail();
        return view('intern.dashboard_before_approve.home_page_dashboard_before_approve_internship_success', compact('application'));
    }

    public function search(Request $request)
    {
        $appId = $request->get('application_id');

        // $typeIcons = [
        //     'WFH' => 'work_from_home.png',
        //     'Onsite' => 'onsite.png',
        //     'Hybrid' => 'hybrid.png',
        // ];

        $application = Application::with('program', 'intern')
            ->where('application_id', $appId)
            ->first();

        return view('intern.dashboard_before_approve.home_page_dashboard_before_approve_application_search', compact('application'));
    }

    public function viewStatus($status, $id)
    {
        $application = Application::with('program', 'intern', 'tasks')->where('application_id', $id)->firstOrFail();

        $statusOrder = ['pending', 'request_application', 'request_document', 'acceptance_terms', 'confirm', 'success', 'cancel', 'reject'];
        $currentIndex = array_search($application->status, $statusOrder);
        $requestedIndex = array_search($status, $statusOrder);

        if ($requestedIndex === false) {
            return redirect()->back()->with('error', 'Invalid status.');
        }

        if ($requestedIndex > $currentIndex) {
            return redirect()->back()->with('error', 'You cannot access this status yet.');
        }

        // // บังคับให้ redirect ไปหน้า status ปัจจุบันเสมอ ถ้าไม่ตรง
        if ($status !== $application->status) {
            return redirect()->route('intern.view-auth_status', ['status' => $application->status, 'id' => $application->application_id]);
        }

        //  เปิดให้ดู status ก่อนหน้าได้
        if ($application->status === 'request_application') {
            $relevantTasks = ['skill_test', 'presentation', 'video', 'checklist', 'registration'];

            $allRelevantTasksDone = $application->tasks
                ->whereIn('task_name', $relevantTasks)
                ->every(fn($task) => $task->status === 'done');

            if ($allRelevantTasksDone && $application->request_application_submitted_at !== null && $status === 'request_application') {
                return redirect()->route('intern.pending-auth_request', ['application_id' => $application->application_id]);
            }
        }

        if ($application->status === 'request_document') {
            $documentTask = $application->tasks->where('task_name', 'document_from_university')->first();

            if ($documentTask && $documentTask->status === 'done' && $application->request_document_submitted_at !== null && $status === 'request_document') {
                return redirect()->route('intern.pending-auth_document_request', ['application_id' => $application->application_id]);
            }
            // return view('intern.dashboard_before_approve.request_document', compact('application')); //  ถ้า status = request_document → ไปหน้า request_document ทันที ไม่สามารถกดไป status อื่นได้
        }

        if ($application->status === 'acceptance_terms') {
            $termsTask = $application->tasks->where('task_name', 'acceptance_terms_form')->first();

            if ($termsTask && $application->acceptance_terms_submitted_at !== null && $status === 'acceptance_terms') {
                return redirect()->route('intern.pending-auth_terms_request', ['application_id' => $application->application_id]);
            }
            // return view('intern.dashboard_before_approve.request_acceptance_term', compact('application')); //  ถ้า status = acceptance_terms → ไปหน้า acceptance_terms ทันที  ไม่สามารถกดไป status อื่นได้
        }

        //  ถ้า status = confirm → ไปหน้า confirm อัตโนมัติ
        if ($application->status === 'confirm' && $status === 'confirm') {
            return view('intern.dashboard_before_approve.request_confirm', compact('application'));
        }

        //  ถ้า status = cancel → ไปหน้า cancel ทันที
        if ($application->status === 'cancel' && $status === 'cancel') {
            return view('intern.dashboard_before_approve.request_cencel', compact('application'));
        }

        //  ถ้า status = reject → ไปหน้า reject ทันที
        // if ($application->status === 'reject' && $status === 'reject') {
        //     return view('intern.dashboard_before_approve.request_reject', compact('application'));
        // }

        //  ถ้า status = request_document → ไปหน้า request_document ทันที
        if ($application->status === 'request_document' && $status === 'request_document') {
            return view('intern.dashboard_before_approve.request_document', compact('application'));
        }


        //  ถ้า status = acceptance_terms → ไปหน้า acceptance_terms ทันที
        if ($application->status === 'acceptance_terms' && $status === 'acceptance_terms') {
            return view('intern.dashboard_before_approve.request_acceptance_term', compact('application'));
        }

        //  ถ้า status = success → ไปหน้า success ทันที
        if ($application->status === 'success' && $status === 'success') {
            return view('intern.dashboard_before_approve.pending_success', compact('application'));
        }

        //  ส่งกลับ view ตาม status ที่ขอ (ปัจจุบันหรือก่อนหน้า)
        switch ($status) {
            case 'pending':
                return view('intern.dashboard_before_approve.home_page_dashboard_before_approve_pending_status', compact('application'));
            case 'request_application':
                return view('intern.dashboard_before_approve.request_application', compact('application'));
            case 'confirm':
                return view('intern.dashboard_before_approve.request_confirm', compact('application'));
            case 'cancel':
                return view('intern.dashboard_before_approve.request_cencel', compact('application'));
            case 'reject':
                return view('intern.dashboard_before_approve.request_reject', compact('application'));
            case 'request_document':
                return view('intern.dashboard_before_approve.request_document', compact('application'));
            case 'acceptance_terms':
                return view('intern.dashboard_before_approve.request_acceptance_term', compact('application'));
            case 'success':
                return view('intern.dashboard_before_approve.pending_success', compact('application'));
            default:
                abort(404);
        }
    }


    public function updateStatus(Request $request)
    {
        $application = Application::where('application_id', $request->application_id)->firstOrFail();

        if ($request->has('status')) {
            $application->status = $request->status;
        }

        if ($request->has('status_due_date')) {
            $application->status_due_date = $request->status_due_date;
        }

        $application->save();

        // ✅ แจ้ง Intern
        $intern = $application->intern;
        if ($intern) {
            $intern->notify(new ApplicationStatusUpdated($application));
        }

        return redirect()->route('intern.view-auth_status', [
            'status' => $application->status,
            'id' => $application->application_id
        ]);
    }


    public function showOnboardHomePage()
    {
        $intern = Auth::guard('intern')->user();
        $internId = $intern->id;
        $application = Application::where('intern_id', $internId)
            ->where('status', 'success')
            ->latest()
            ->first();

        $supervisor = Supervisor::where('intern_id', $internId)->first();

        return view('intern.dashboard_after_approve.home_page_onboard', compact('application', 'intern', 'supervisor'));
    }

    public function showOnboardPage()
    {
        $internId = Auth::guard('intern')->id();

        // ดึง application ล่าสุดที่ได้รับการอนุมัติแล้ว
        $application = Application::where('intern_id', $internId)
            ->where('status', 'success')
            ->latest()
            ->first();

        // ดึง onboarding schedule ที่เชื่อมกับ application
        $schedule = OnboardingSchedule::with('agendas')->where('application_id', $application->id)->first();

        return view('intern.dashboard_after_approve.onboard', compact('application', 'schedule'));
    }

    public function confirm(Request $request)
    {
        $internId = Auth::guard('intern')->id();

        $application = Application::where('intern_id', $internId)
            ->where('status', 'success')
            ->latest()
            ->first();

        $schedule = OnboardingSchedule::where('application_id', $application->id)->first();

        if ($schedule && !$schedule->is_confirmed) {
            $schedule->update([
                'is_confirmed' => true,
                'confirmed_at' => now(),
            ]);

            $intern = $application->intern;
            if ($intern) {
                $intern->notify(new OnboardingConfirmed($schedule));
            }
        }

        return redirect('/intern/orientation');
    }

    // public function showOrientationPage()
    // {
    //     $internId = Auth::guard('intern')->id();
    //     $application = Application::where('intern_id', $internId)->latest()->first();

    //     return view('intern.dashboard_after_approve.orientation', compact('application'));
    // }

    public function submitRequestApplication(Request $request)
    {
        $id = $request->get('id');
        $application = Application::with('tasks')->where('application_id', $id)->firstOrFail();

        //  Task ที่ต้องตรวจสอบว่า Done เท่านั้น
        $requiredTasks = ['skill_test', 'presentation', 'video', 'checklist', 'registration'];

        //  ดึง tasks เฉพาะที่ต้องเช็ค
        $tasksToCheck = $application->tasks->whereIn('task_name', $requiredTasks);

        //  ตรวจสอบ tasks ที่เกี่ยวข้องว่า Done หรือไม่
        $allRequiredTasksDone = $tasksToCheck->every(fn($task) => $task->status === 'done');

        if ($allRequiredTasksDone) {
            $application->request_application_submitted_at = now();
            //    $application->status = 'request_document'; // หรือเปลี่ยนไปขั้นถัดไป
            $application->save();

            return view('intern.dashboard_before_approve.request_application_success', compact('application'));
        }


        //  ยังไม่ Done ทั้งหมด
        return redirect()->back()->with('error', 'Please complete all required tasks before submitting.');
    }

    public function pendingRequest(Request $request)
    {
        $applicationId = $request->get('application_id');

        // ดึงข้อมูลจาก application_id
        $application = Application::with('program', 'intern', 'tasks')->where('application_id', $applicationId)->firstOrFail();

        // ส่งไปยัง View ที่ต้องการ
        return view('intern.dashboard_before_approve.pending_application', compact('application'));
    }

    public function submitRequestDocument(Request $request)
    {
        $id = $request->get('id');
        $application = Application::with('tasks')->where('application_id', $id)->firstOrFail();

        if ($application->status !== 'request_document') {
            return redirect()->back()->with('error', 'Invalid status.');
        }

        $documentTask = $application->tasks->where('task_name', 'document_from_university')->first();

        if ($documentTask && $documentTask->status === 'done') {
            $application->request_document_submitted_at = now();
            // $application->status = 'acceptance_terms'; 
            $application->save();

            return view('intern.dashboard_before_approve.request_document_success', compact('application'));
        }

        return redirect()->back()->with('error', 'Please complete your document before submitting.');
    }


    public function pendingDocumentRequest(Request $request)
    {
        $applicationId = $request->get('application_id');

        // ดึงข้อมูลจาก application_id
        $application = Application::with('program', 'intern', 'tasks')->where('application_id', $applicationId)->firstOrFail();

        // ส่งไปยัง View ที่ต้องการ
        return view('intern.dashboard_before_approve.pending_document', compact('application'));
    }

    public function submitAcceptanceTerms(Request $request)
    {
        $id = $request->get('id');
        $application = Application::with('tasks')->where('application_id', $id)->firstOrFail();

        if ($application->status !== 'acceptance_terms') {
            return redirect()->back()->with('error', 'Invalid status.');
        }

        $termsTask = $application->tasks->where('task_name', 'acceptance_terms_form')->first();

        if ($termsTask && $termsTask->status === 'done') {
            $application->acceptance_terms_submitted_at = now();
            //  $application->status = 'success'; //  เปลี่ยน status หลังส่ง terms
            $application->save();

            return view('intern.dashboard_before_approve.request_acceptance_term_success', compact('application'));
        }

        return redirect()->back()->with('error', 'Please complete acceptance terms before submitting.');
    }

    public function pendingTermsRequest(Request $request)
    {
        $applicationId = $request->get('application_id');

        // ดึงข้อมูลจาก application_id
        $application = Application::with('program', 'intern', 'tasks')->where('application_id', $applicationId)->firstOrFail();

        // ส่งไปยัง View ที่ต้องการ
        return view('intern.dashboard_before_approve.pending_acceptance_term', compact('application'));
    }



    // public function showRequestDocumentPending($id)
    // {
    //     $application = Application::with('program', 'intern', 'tasks')->where('application_id', $id)->firstOrFail();

    //     return view('intern.dashboard_before_approve.request_acceptance_term', compact('application'));
    // }
}
