<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\ApplicationTaskDocument;
use App\Models\ApplicationTask;
use App\Models\RegistrationForm;
use App\Models\AcceptanceTerm;
use App\Models\SkillTest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DocumentController extends Controller
{
    /**
     * แสดงเอกสารทั้งหมดของ intern
     */
    public function index()
    {
        $documents = Document::where('intern_id', auth('intern')->id())->get();
        return view('intern.documents.index', compact('documents'));
    }

    /**
     * แสดงฟอร์มอัปโหลดเอกสารใหม่
     */
    public function create()
    {
        return view('intern.documents.create');
    }

    /**
     * บันทึกเอกสารใหม่
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png',
        ]);

        $filePath = $request->file('file')->store('documents');

        Document::create([
            'intern_id' => auth('intern')->id(),
            'type' => $request->type,
            'file_url' => $filePath,
            'uploaded_at' => now(),
        ]);

        return redirect()->route('intern.documents.index')->with('success', 'อัปโหลดเอกสารเรียบร้อย');
    }

    /**
     * แสดงเอกสารเดียว (ดูรายละเอียด)
     */
    public function show($id)
    {
        $document = Document::where('id', $id)
            ->where('intern_id', auth('intern')->id())
            ->firstOrFail();

        return view('intern.documents.show', compact('document'));
    }

    /**
     * แสดงฟอร์มแก้ไขเอกสาร (หากระบบอนุญาต)
     */
    public function edit($id)
    {
        $document = Document::where('id', $id)
            ->where('intern_id', auth('intern')->id())
            ->firstOrFail();

        return view('intern.documents.edit', compact('document'));
    }

    /**
     * อัปเดตเอกสาร
     */
    public function update(Request $request, $id)
    {
        $document = Document::where('id', $id)
            ->where('intern_id', auth('intern')->id())
            ->firstOrFail();

        $request->validate([
            'type' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        ]);

        $document->type = $request->type;

        if ($request->hasFile('file')) {
            $document->file_url = $request->file('file')->store('documents');
            $document->uploaded_at = now();
        }

        $document->save();

        return redirect()->route('intern.documents.index')->with('success', 'อัปเดตเอกสารเรียบร้อย');
    }

    /**
     * ลบเอกสาร
     */
    public function destroy($id)
    {
        $document = Document::where('id', $id)
            ->where('intern_id', auth('intern')->id())
            ->firstOrFail();

        $document->delete();

        return redirect()->route('intern.documents.index')->with('success', 'ลบเอกสารแล้ว');
    }

    public function submitPresentation(Request $request, $applicationTaskId)
    {
        $request->validate([
            'presentation_file' => 'required|file|max:10240|mimes:pdf,ppt,pptx,zip',
        ]);

        $file = $request->file('presentation_file');
        $originalName = $file->getClientOriginalName();
        $filename = time() . '_' . $originalName;
        $filePath = $file->storeAs('presentation_files', $filename, 'public');

        // บันทึกไฟล์
        ApplicationTaskDocument::create([
            'application_task_id' => $applicationTaskId,
            'document_type' => 'presentation',
            'file_path' => $filePath,
            // 'original_name' => $originalName,
            'file_type' => $file->getClientOriginalExtension(),
            'status' => 'done',
        ]);

        // อัปเดต Task เป็น done
        $task = ApplicationTask::findOrFail($applicationTaskId);
        $task->status = 'done';
        $task->save();

        // กลับไปหน้าเดิม + flash message
        return back()->with('success', 'Presentation uploaded successfully!');
    }

    public function showPresentationForm($task_id)
    {
        $task = ApplicationTask::findOrFail($task_id);

        return view('intern.presentation_form', compact('task'));
    }

    // public function showSkillTestForm($task_id)
    // {
    //     $task = ApplicationTask::findOrFail($task_id);

    //     return view('intern.skill_test_form', compact('task'));
    // }

    public function showSkillTestForm($application_task_id)
    {
        // ดึง Task
        $task = ApplicationTask::findOrFail($application_task_id);

        // ดึง Application ที่ task นี้อยู่ภายใต้
        $application = $task->application;

        // ดึง Program ID จาก application
        $programId = $application->program_id;

        // ดึง Skill Test ของ Program
        $skillTest = SkillTest::where('program_id', $programId)->first();

        // ดึง Topic ที่ส่งแล้ว
        $submittedTopics = ApplicationTaskDocument::where('application_task_id', $task->id)
            ->pluck('document_type')
            ->unique()
            ->toArray();

        return view('intern.skill_test_form', compact('task', 'submittedTopics', 'skillTest'));
    }


    public function submitSkillTestForm(Request $request, $application_task_id)
    {
        $request->validate([
            'selected_topic' => 'required|in:1,2,3',
            'answer_type' => 'required|in:file,link',
            'answer_file' => 'nullable|file|max:10240', // 10MB
            'answer_link' => 'nullable|url',
        ]);

        $task = ApplicationTask::findOrFail($application_task_id);

        // เช็คว่าหัวข้อนี้ส่งแล้วหรือยัง
        $existing = ApplicationTaskDocument::where('application_task_id', $task->id)
            ->where('document_type', $request->selected_topic)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'This topic has already been submitted.');
        }

        // บันทึกเอกสารใหม่
        $document = new ApplicationTaskDocument();
        $document->application_task_id = $task->id;
        $document->document_type = $request->selected_topic;
        $document->status = 'done'; // สถานะของเอกสาร

        if ($request->answer_type === 'file' && $request->hasFile('answer_file')) {
            $file = $request->file('answer_file');
            $topicFolder = 'skill_test/topic_' . $request->selected_topic;

            // ตั้งชื่อไฟล์ไม่ให้ซ้ำ
            $fileName = time() . '_' . $file->getClientOriginalName();

            // เก็บไฟล์ใน storage/app/public/skill_test/topic_X/
            $path = $file->storeAs($topicFolder, $fileName, 'public');

            $document->file_type = $file->getClientOriginalExtension();
            $document->file_path = 'storage/' . $path; // สำหรับแสดงผลผ่าน public/storage/
            $document->link_url = null;
        } elseif ($request->answer_type === 'link') {
            $document->file_type = 'link';
            $document->link_url = $request->answer_link; // ยังคงเก็บใน DB ด้วย
            $document->file_path = null;

            //  เก็บลิงก์ลงไฟล์
            $topicFolder = 'skill_test/link_url_' . $request->selected_topic;
            $fileName = 'link_' . time() . '.txt';

            // เขียนลิงก์ลงไฟล์
            Storage::disk('public')->put($topicFolder . '/' . $fileName, $request->answer_link);

            // บันทึก path ของไฟล์ลิงก์ (ถ้าต้องการใช้ต่อ)
            $document->file_path = 'storage/' . $topicFolder . '/' . $fileName;
        }

        $document->save();

        //  เช็คว่าครบ 3 Topics แล้วหรือยัง
        $requiredTopics = ['1', '2', '3'];
        $submittedTopics = ApplicationTaskDocument::where('application_task_id', $task->id)
            ->where('status', 'done') // เช็คเฉพาะเอกสารที่สถานะ done แล้ว
            ->pluck('document_type')
            ->unique()
            ->toArray();

        $missingTopics = array_diff($requiredTopics, $submittedTopics);

        if (empty($missingTopics)) {
            $task->status = 'done'; // ถ้าครบ 3 หัวข้อ อัปเดต task เป็น done
        } else {
            $task->status = 'in_progress'; // 
        }

        $task->save();

        return redirect()->route('intern.skill_test.form', ['task_id' => $task->id])
            ->with('success', 'Skill test submitted successfully!');
    }

    public function showIntroduceVideoForm($task_id)
    {
        $task = ApplicationTask::findOrFail($task_id);

        return view('intern.introduction_video', compact('task'));
    }

    public function submitIntroduceVideoForm(Request $request, $task_id)
    {
        $request->validate([
            'video_file' => 'required|file|mimes:mp4|max:102400', // 100MB
        ]);

        $file = $request->file('video_file');
        $fileName = time() . '_' . $file->getClientOriginalName();

        //  เก็บไฟล์ใน storage/app/public/introduce_video/
        $path = $file->storeAs('introduce_video', $fileName, 'public');

        //  บันทึกข้อมูลลงฐานข้อมูล
        $document = new ApplicationTaskDocument();
        $document->application_task_id = $task_id; // ต้องมี task_id
        $document->document_type = 'introduce_video'; // ✅ ต้องมี document_type (เช่นวิดีโอ)
        $document->file_type = 'mp4';
        $document->file_path = 'storage/' . $path;
        $document->link_url = null;
        $document->status = 'done';
        $document->save();

        // อัปเดตสถานะของตาราง application_tasks เป็น done
        $task = ApplicationTask::findOrFail($task_id);
        $task->status = 'done';
        $task->save();

        return redirect()->back()->with('success', 'Video submitted successfully!');
    }


    public function showDocumentChecklistForm($task_id)
    {
        $task = ApplicationTask::findOrFail($task_id);

        $uploadedTypes = ApplicationTaskDocument::where('application_task_id', $task_id)
            ->where('status', 'done') //  ดึงเฉพาะไฟล์ที่ส่งเสร็จแล้ว
            ->pluck('document_type')
            ->toArray(); // เช่น ['id_card', 'transcript']

        return view('intern.document_checklist', compact('task', 'uploadedTypes'));
    }


    public function submitDocumentChecklistForm(Request $request, $task_id)
    {
        // Validate เฉพาะไฟล์ที่มีการส่งมา
        $request->validate([
            'id_card_file' => 'sometimes|file|mimes:pdf|max:10240',
            'house_reg_file' => 'sometimes|file|mimes:pdf|max:10240',
            'transcript_file' => 'sometimes|file|mimes:pdf|max:10240',
        ]);

        $files = [
            'id_card_file' => 'id_card',
            'house_reg_file' => 'house_registration',
            'transcript_file' => 'transcript',
        ];

        $uploaded = false;

        foreach ($files as $inputName => $docType) {
            if ($request->hasFile($inputName)) {
                $file = $request->file($inputName);
                $fileName = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('document_checklist/' . $docType, $fileName, 'public');

                //  อัปเดตหรือสร้างใหม่ (หากไม่มี)
                ApplicationTaskDocument::updateOrCreate(
                    [
                        'application_task_id' => $task_id,
                        'document_type' => $docType,
                    ],
                    [
                        'file_type' => 'pdf',
                        'file_path' => 'storage/' . $path,
                        'link_url' => null,
                        'status' => 'done',
                    ]
                );

                $uploaded = true;
            }
        }

        if ($uploaded) {
            // เช็กว่าเอกสารครบ 3 ประเภทหรือยัง
            $documentTypesRequired = ['id_card', 'house_registration', 'transcript'];

            $existingDocumentTypes = ApplicationTaskDocument::where('application_task_id', $task_id)
                ->whereIn('document_type', $documentTypesRequired)
                ->pluck('document_type')
                ->toArray();

            if (empty(array_diff($documentTypesRequired, $existingDocumentTypes))) {
                $task = ApplicationTask::findOrFail($task_id);
                $task->status = 'done';
                $task->save();
            }

            return response()->json(['message' => 'Files uploaded successfully!']);
        } else {
            return response()->json(['message' => 'No files uploaded.'], 400);
        }
    }


    public function showRegistrationForm($task_id)
    {
        $task = ApplicationTask::findOrFail($task_id);

        return view('intern.internship_registration_form', compact('task'));
    }


    public function submitRegistrationForm(Request $request, $task_id)
    {
        $data = $request->all();

        //  แปลง date_of_birth เป็น Y-m-d
        if (!empty($data['date_of_birth'])) {
            try {
                $data['date_of_birth'] = Carbon::createFromFormat('m/d/Y', $data['date_of_birth'])->format('Y-m-d');
            } catch (\Exception $e) {
                return back()->withErrors(['date_of_birth' => 'Invalid date format']);
            }
        }

        //  Validate ข้อมูล
        $validated = validator($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'university' => 'nullable|string|max:255',
            'qualification' => 'nullable|string|max:255',
            'major' => 'nullable|string|max:255',
            'gpa' => 'nullable|numeric|between:0,4.00',
            'nickname' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
            'blood_type' => 'nullable|string|max:10',
            'line_id' => 'nullable|string|max:255',
            'strength' => 'nullable|string|max:1000',
            'weakness' => 'nullable|string|max:1000',
            'opportunity' => 'nullable|string|max:1000',
            'threat' => 'nullable|string|max:1000',
            'position' => 'required|string|max:255',
            'pc_own' => 'nullable|boolean',
            'internship_period' => 'nullable|string|max:255',
            'reason' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:255',
            'internship_type' => 'nullable|string|max:255',
            'resume_file' => 'nullable|file|mimes:pdf|max:5120',
        ])->validate();

        //  หา registration_form จาก application_task_id
        $form = RegistrationForm::where('application_task_id', $task_id)->first();

        if ($form) {
            // อัปเดต
            $form->fill($validated);
        } else {
            // ยังไม่มี → สร้างใหม่
            $form = new RegistrationForm($validated);
            $form->application_task_id = $task_id;
        }

        //  อัปโหลดไฟล์ Resume ใหม่ และลบไฟล์เก่าออกก่อน
        if ($request->hasFile('resume_file')) {
            // ลบไฟล์เดิมก่อน (ถ้ามี)
            if (!empty($form->resume_file) && Storage::disk('public')->exists($form->resume_file)) {
                Storage::disk('public')->delete($form->resume_file);
            }

            // แล้วค่อยอัปโหลดไฟล์ใหม่
            $fileName = time() . '_' . $request->file('resume_file')->getClientOriginalName();
            $path = $request->file('resume_file')->storeAs('internship_registration/resumes', $fileName, 'public');
            $form->resume_file = $path;
        }

        $form->save();

        //  Update Status ของ Task ให้เป็น done
        $task = ApplicationTask::findOrFail($task_id);
        $task->status = 'done';
        $task->save();

        return redirect()->back()->with('success', 'Form submitted successfully!');
    }


    public function showDocFromUniversity($task_id)
    {
        // $task = ApplicationTask::findOrFail($task_id);
        $task = ApplicationTask::with('application.intern')->findOrFail($task_id);

        // ดึง Application ผ่านความสัมพันธ์
        $application = $task->application;

        return view('intern.document_from_university', compact('application', 'task'));
    }

    public function submitDocFromUniversity(Request $request, $applicationTaskId)
    {
        $request->validate([
            'document_file' => 'required|file|max:10240|mimes:pdf',
        ]);

        $file = $request->file('document_file');
        $originalName = $file->getClientOriginalName();
        $filename = time() . '_' . $originalName;

        $filePath = $file->storeAs('document_university', $filename, 'public');

        ApplicationTaskDocument::create([
            'application_task_id' => $applicationTaskId,
            'document_type' => 'document_from_universit',
            'file_path' => $filePath,
            'file_type' => $file->getClientOriginalExtension(),
            'status' => 'done',
        ]);

        $task = ApplicationTask::findOrFail($applicationTaskId);
        $task->status = 'done';
        $task->save();

        return back()->with('success', 'University document uploaded successfully!');
    }



    public function showAcceptanceForm($task_id)
    {
        // $task = ApplicationTask::findOrFail($task_id);
        $task = ApplicationTask::with('application.intern', 'acceptanceTerm')->findOrFail($task_id);

        // ดึง Application ผ่านความสัมพันธ์
        $application = $task->application;

        return view('intern.acceptance_terms_form_fill', compact('application', 'task'));
    }



    public function submitAcceptanceForm(Request $request, $application_task_id)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'university' => 'nullable|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'internship_period' => 'nullable|string|max:255',

            'term_hybrid' => 'required|in:accepted,not_accepted',
            'term_confidential' => 'required|in:accepted,not_accepted',
            'term_rules' => 'required|in:accepted,not_accepted',
            'term_self_learning' => 'required|in:accepted,not_accepted',
        ]);

        $validated['application_task_id'] = $application_task_id;

        AcceptanceTerm::updateOrCreate(
            ['application_task_id' => $application_task_id],
            $validated
        );

        // อัปเดตสถานะ task
        ApplicationTask::findOrFail($application_task_id)->update(['status' => 'done']);

        return back()->with('success', 'Acceptance terms submitted successfully!');
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'task_id' => 'required|exists:application_tasks,id',
            'status' => 'required|in:pending,done',
        ]);

        $task = ApplicationTask::findOrFail($request->task_id);
        $task->status = $request->status;
        $task->save();

        return back()->with('success', 'Task status updated successfully.');
    }
}
