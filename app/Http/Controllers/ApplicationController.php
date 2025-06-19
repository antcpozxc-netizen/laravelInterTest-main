<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\InternProgram;
use App\Models\Intern;
use App\Notifications\ApplicationStatusUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ApplicationController extends Controller
{
    /**
     * แสดงรายการใบสมัครของ intern คนปัจจุบัน
     */
    public function index()
    {
        $internId = auth('intern')->id();
        $applications = Application::with('program')
            ->where('intern_id', $internId)
            ->latest()
            ->get();

        return view('intern.applications.index', compact('applications'));
    }

    /**
     * แสดงฟอร์มสมัครโปรแกรม
     */
    public function create($programId)
    {
        $program = InternProgram::findOrFail($programId);

        // ส่งข้อมูลจำเป็นไปยัง internship.blade.php
        return view('intern.internship', [
            'title' => $program->title,
            'category' => $program->category,
            'positions' => $program->total_positions,
            'currentCategory' => $program->category,
            'program' => $program
        ]);
    }

    /**
     * บันทึกใบสมัครใหม่
     */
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
        return redirect()->route('intern.application.success', ['id' => $applicationId]);
    }

    public function success($id)
    {
        $application = Application::with('program', 'intern')->where('application_id', $id)->firstOrFail();
        return view('intern\application_success', compact('application'));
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

        return view('intern.application_search', compact('application'));
    }


    public function showProgramList()
    {
        $selected = request('category');
        $search = request('search');

        $programs = InternProgram::where('status', 'open')
            ->when($selected, fn($query) => $query->where('category', $selected))
            ->when($search, fn($query) => $query->where('title', 'like', '%' . $search . '%'))
            ->paginate(5)
            ->withQueryString(); // ✅ คง query string เวลาคลิกเปลี่ยนหน้า

        $categoryTabs = InternProgram::where('status', 'open')->distinct('category')->pluck('category');
        $currentCategory = $selected;

        $totalPrograms = InternProgram::where('status', 'open')->count();
        $totalPositions = InternProgram::where('status', 'open')->sum('total_positions');
        $totalCategories = InternProgram::where('status', 'open')->distinct('category')->count('category');

        return view('intern.program', compact(
            'programs',
            'categoryTabs',
            'currentCategory',
            'totalPrograms',
            'totalPositions',
            'totalCategories'
        ));
    }






    public function pendingStatus(Request $request)
    {
        $id = $request->get('id');
        $application = Application::with('program', 'intern')->where('application_id', $id)->firstOrFail();

        //  ถ้าไม่ใช่ pending ให้ redirect ไปยัง viewStatus แทน
        if ($application->status !== 'pending') {
            return redirect()->route('intern.view_status', ['status' => $application->status, 'id' => $id]);
        }

        // ถ้า status = pending ก็แสดงหน้านี้ต่อ
        return view('intern.pending_status', compact('application'));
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
            return redirect()->route('intern.view_status', ['status' => $application->status, 'id' => $application->application_id]);
        }

        //  เปิดให้ดู status ก่อนหน้าได้
        if ($application->status === 'request_application') {
            $relevantTasks = ['skill_test', 'presentation', 'video', 'checklist', 'registration'];

            $allRelevantTasksDone = $application->tasks
                ->whereIn('task_name', $relevantTasks)
                ->every(fn($task) => $task->status === 'done');

            if ($allRelevantTasksDone && $application->request_application_submitted_at !== null && $status === 'request_application') {
                return redirect()->route('intern.pending_request', ['application_id' => $application->application_id]);
            }
        }

        if ($application->status === 'request_document') {
            $documentTask = $application->tasks->where('task_name', 'document_from_university')->first();

            if ($documentTask && $documentTask->status === 'done' && $application->request_document_submitted_at !== null && $status === 'request_document') {
                return redirect()->route('intern.pending_document_request', ['application_id' => $application->application_id]);
            }
            return view('intern.request_internship_document_submission', compact('application'));
        }

        if ($application->status === 'acceptance_terms') {
            $termsTask = $application->tasks->where('task_name', 'acceptance_terms_form')->first();

            if ($termsTask && $application->acceptance_terms_submitted_at !== null && $status === 'acceptance_terms') {
                return redirect()->route('intern.pending_terms_request', ['application_id' => $application->application_id]);
            }
            // return view('intern.acceptance_terms_form_success', compact('application'));
        }

        //  ถ้า status = confirm → ไปหน้า confirm อัตโนมัติ
        if ($application->status === 'confirm' && $status === 'confirm') {
            return view('intern.request_internship_document_pending', compact('application'));
        }

        //  ถ้า status = cancel → ไปหน้า cancel ทันที
        if ($application->status === 'cancel' && $status === 'cancel') {
            return view('intern.request_internship_document_cencel', compact('application'));
        }

        //  ถ้า status = acceptance_terms → ไปหน้า acceptance_terms ทันที
        if ($application->status === 'acceptance_terms' && $status === 'acceptance_terms') {
            return view('intern.acceptance_terms_form', compact('application'));
        }

        //  ถ้า status = success → ไปหน้า success ทันที
        if ($application->status === 'success' && $status === 'success') {
            return view('intern.pending_confirm', compact('application'));
        }

        //  ส่งกลับ view ตาม status ที่ขอ (ปัจจุบันหรือก่อนหน้า)
        switch ($status) {
            case 'pending':
                return view('intern.pending_status', compact('application'));
            case 'request_application':
                return view('intern.request_internship_application', compact('application'));
            case 'confirm':
                return view('intern.request_internship_document_pending', compact('application'));
            case 'cancel':
                return view('intern.request_internship_document_cencel', compact('application'));
            case 'reject':
                return view('intern.request_internship_document_reject', compact('application'));
            case 'request_document':
                return view('intern.request_internship_document_submission', compact('application'));
            case 'acceptance_terms':
                return view('intern.acceptance_terms_form', compact('application'));
            case 'success':
                return view('intern.success_login_register', compact('application'));
            default:
                abort(404);
        }
    }


    // public function showRequestApplication(Request $request)
    // {
    //     $id = $request->get('id');
    //     $application = Application::with('program', 'intern')->where('application_id', $id)->firstOrFail();

    //     //  ตรวจสอบว่า status เป็น request_application หรือไม่
    //     if ($application->status !== 'request_application') {
    //         return redirect()->back()->with('error', 'You cannot access this status yet.');
    //     }

    //     return view('intern.request_internship_application', compact('application'));
    // }

    /**
     * แสดงใบสมัครเดียว
     */
    // public function show($id)
    // {
    //     $application = Application::with('program')->where('id', $id)->where('intern_id', auth('intern')->id())->firstOrFail();
    //     return view('intern.applications.show', compact('application'));
    // }

    // /**
    //  * แสดงฟอร์มแก้ไข (ถ้าระบบอนุญาตให้แก้)
    //  */
    // public function edit($id)
    // {
    //     $application = Application::where('id', $id)->where('intern_id', auth('intern')->id())->firstOrFail();
    //     $programs = InternProgram::where('status', 'open')->get();
    //     return view('intern.applications.edit', compact('application', 'programs'));
    // }

    // /**
    //  * อัปเดตใบสมัคร
    //  */
    // public function update(Request $request, $id)
    // {
    //     $application = Application::where('id', $id)->where('intern_id', auth('intern')->id())->firstOrFail();

    //     $request->validate([
    //         'start_date' => 'required|date',
    //         'end_date' => 'required|date|after_or_equal:start_date',
    //         'internship_type' => 'required|in:onsite,remote,hybrid',
    //         'resume_file' => 'nullable|file|mimes:pdf',
    //         'portfolio_file' => 'nullable|file|mimes:pdf',
    //     ]);

    //     $application->start_date = $request->start_date;
    //     $application->end_date = $request->end_date;
    //     $application->internship_type = $request->internship_type;

    //     if ($request->hasFile('resume_file')) {
    //         $application->resume_file = $request->file('resume_file')->store('resumes');
    //     }

    //     if ($request->hasFile('portfolio_file')) {
    //         $application->portfolio_file = $request->file('portfolio_file')->store('portfolios');
    //     }

    //     $application->save();

    //     return redirect()->route('intern.applications.index')->with('success', 'อัปเดตใบสมัครเรียบร้อยแล้ว');
    // }

    /**
     * ลบใบสมัคร (ถ้ายัง pending)
     */
    public function destroy($id)
    {
        $application = Application::where('id', $id)->where('intern_id', auth('intern')->id())->firstOrFail();

        if ($application->status !== 'pending') {
            return back()->with('error', 'ไม่สามารถลบใบสมัครที่ได้รับการพิจารณาแล้ว');
        }

        $application->delete();
        return redirect()->route('intern.applications.index')->with('success', 'ลบใบสมัครแล้ว');
    }

    /**
     * เช็คหน้า REQUEST INTERNSHIP APPLICATION
     */

    public function pendingRequest(Request $request)
    {
        $applicationId = $request->get('application_id');

        // ดึงข้อมูลจาก application_id
        $application = Application::with('program', 'intern', 'tasks')->where('application_id', $applicationId)->firstOrFail();

        // ส่งไปยัง View ที่ต้องการ
        return view('intern.pending_request_internship_application', compact('application'));
    }

    public function pendingDocumentRequest(Request $request)
    {
        $applicationId = $request->get('application_id');

        // ดึงข้อมูลจาก application_id
        $application = Application::with('program', 'intern', 'tasks')->where('application_id', $applicationId)->firstOrFail();

        // ส่งไปยัง View ที่ต้องการ
        return view('intern.pending_request_internship_document', compact('application'));
    }

    public function pendingTermsRequest(Request $request)
    {
        $applicationId = $request->get('application_id');

        // ดึงข้อมูลจาก application_id
        $application = Application::with('program', 'intern', 'tasks')->where('application_id', $applicationId)->firstOrFail();

        // ส่งไปยัง View ที่ต้องการ
        return view('intern.pending_acceptance_terms', compact('application'));
    }


    // function submit แต่ละหน้า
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

            return view('intern.request_internship_application_success', compact('application'));
        }


        //  ยังไม่ Done ทั้งหมด
        return redirect()->back()->with('error', 'Please complete all required tasks before submitting.');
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
            // $application->status = 'acceptance_terms'; // เปลี่ยน Status (คอมเมนต์ไว้)
            $application->save();

            return view('intern.request_internship_document_submission_success', compact('application'));
        }

        return redirect()->back()->with('error', 'Please complete your document before submitting.');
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

            return view('intern.acceptance_terms_form_success', compact('application'));
        }

        return redirect()->back()->with('error', 'Please complete acceptance terms before submitting.');
    }



    public function showRequestDocumentPending($id)
    {
        $application = Application::with('program', 'intern', 'tasks')->where('application_id', $id)->firstOrFail();

        return view('intern.request_internship_document_pending', compact('application'));
    }


    // หน้า confirm updateStatus
    // public function updateStatus(Request $request)
    // {
    //     $data = $request->all();
    //     Log::info($data); // Debug ดูข้อมูลก่อน

    //     $application = Application::where('application_id', $request->application_id)->firstOrFail();
    //     $application->status = $request->status;  // จะได้เป็น 'request_document'
    //     $application->save();

    //     return redirect()->route('intern.view_status', ['status' => $request->status, 'id' => $application->application_id]);
    // }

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

        return redirect()->route('intern.view_status', [
            'status' => $application->status,
            'id' => $application->application_id
        ]);
    }
}
