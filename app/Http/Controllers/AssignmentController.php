<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Intern;
use App\Models\Application;
use App\Models\AssignmentComment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class AssignmentController extends Controller
{
    /**
     * แสดงงานทั้งหมดที่ HR มอบหมาย
     */
    public function index()
    {
        $assignments = Assignment::with('intern')
            ->where('hr_account_id', auth('hr')->id())
            ->latest()
            ->get();

        return view('hr.assignments.index', compact('assignments'));
    }

    public function showAssignment(Request $request)
    {
        $internId = Auth::guard('intern')->id();
        $application = Application::where('intern_id', $internId)->latest()->first();

        //  รับวันที่จาก query หรือใช้วันนี้เป็น default
        $selectedDate = $request->query('date', now()->toDateString());



        $assignments = Assignment::where('intern_id', $internId)
            ->where('due_date', $selectedDate)
            ->orderBy('start_time')
            ->get();

        if ($request->has('search')) {
            $assignments = $assignments->filter(function ($task) use ($request) {
                return stripos($task->title, $request->search) !== false;
            });
        }

        return view('intern.dashboard_after_approve.home_page_onboard_assignment_task', compact('application', 'selectedDate', 'assignments'));
    }

    /**
     * แสดงฟอร์มมอบหมายงานใหม่
     */
    public function create()
    {
        $interns = Intern::all(); // อาจกรองเฉพาะ intern ที่อยู่ในบริษัทนี้
        return view('hr.assignments.create', compact('interns'));
    }

    /**
     * บันทึกงานใหม่
     */
    public function store(Request $request)
    {
        $intern = Auth::guard('intern')->user();
        $internId = $intern->id;

        //  ดึง hr_id จากโปรแกรมที่ intern สมัครล่าสุด
        $application = $intern->applications()->latest()->first();
        $hrId = optional($application->program)->hr_account_id;

        if (!$hrId) {
            return back()->with('error', 'ไม่สามารถระบุ HR ของคุณได้');
        }

        //  กรอง tasks ที่ไม่มี title ออก
        $filtered = collect($request->input('tasks'))
            ->filter(fn($task) => !empty($task['title']))
            ->values()
            ->toArray();

        $request->merge(['tasks' => $filtered]);

        //  validate
        $validated = $request->validate([
            'tasks' => 'required|array',
            'tasks.*.title' => 'required|string|max:255',
            'tasks.*.start_time' => 'nullable|date_format:H:i',
            'tasks.*.end_time' => 'nullable|date_format:H:i',
            'tasks.*.status' => 'required|in:Completed,Pending,Not started',
            'tasks.*.file' => 'nullable|file|mimes:pdf,docx,jpg,jpeg,png,zip|max:10240',
            'tasks.*.id' => 'nullable|integer|exists:assignments,id',
            'due_date' => 'required|date',
        ]);

        foreach ($validated['tasks'] as $index => $task) {
            $file = $request->file("tasks.$index.file");
            $filePath = null;
            $originalName = null;

            if (!empty($task['id'])) {
                $assignment = Assignment::find($task['id']);
                if (!$assignment) continue;

                if ($file) {
                    //  ลบไฟล์เดิม (ถ้ามี)
                    if ($assignment->file_path && Storage::disk('public')->exists($assignment->file_path)) {
                        Storage::disk('public')->delete($assignment->file_path);
                    }

                    //  อัปโหลดไฟล์ใหม่
                    $originalName = $file->getClientOriginalName();
                    $extension = $file->getClientOriginalExtension();
                    $filename = uniqid() . '_' . pathinfo($originalName, PATHINFO_FILENAME) . '.' . $extension;
                    $filePath = $file->storeAs("assignments/{$extension}", $filename, 'public');
                }

                //  อัปเดตข้อมูล
                $assignment->update([
                    'title' => $task['title'],
                    'start_time' => $task['start_time'],
                    'end_time' => $task['end_time'],
                    'status' => $task['status'],
                    'file_path' => $filePath ?? $assignment->file_path,
                    'original_file_name' => $originalName ?? $assignment->original_file_name,
                ]);
            } else {
                //  กรณีสร้างใหม่
                if ($file) {
                    $originalName = $file->getClientOriginalName();
                    $extension = $file->getClientOriginalExtension();
                    $filename = uniqid() . '_' . pathinfo($originalName, PATHINFO_FILENAME) . '.' . $extension;
                    $filePath = $file->storeAs("assignments/{$extension}", $filename, 'public');
                }

                Assignment::create([
                    'intern_id' => $internId,
                    'hr_account_id' => $hrId,
                    'title' => $task['title'],
                    'start_time' => $task['start_time'],
                    'end_time' => $task['end_time'],
                    'status' => $task['status'],
                    'file_path' => $filePath,
                    'original_file_name' => $originalName,
                    'due_date' => $validated['due_date'],
                ]);
            }
        }

        return back()->with('success', 'Tasks saved successfully.');
    }



    /**
     * แสดงรายละเอียดงานเดียว
     */
    public function show($id)
    {
        $assignment = Assignment::with('intern')->findOrFail($id);
        return view('hr.assignments.show', compact('assignment'));
    }

    /**
     * แสดงฟอร์มแก้ไขงาน
     */
    public function edit($id)
    {
        $assignment = Assignment::findOrFail($id);
        $interns = Intern::all();
        return view('hr.assignments.edit', compact('assignment', 'interns'));
    }

    /**
     * อัปเดตงาน
     */
    public function update(Request $request, $id)
    {
        $assignment = Assignment::findOrFail($id);

        $request->validate([
            'intern_id' => 'required|exists:interns,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date|after_or_equal:today',
            'status' => 'required|in:assigned,submitted,reviewed',
            'comment' => 'nullable|string',
        ]);

        $assignment->update($request->only([
            'intern_id',
            'title',
            'description',
            'due_date',
            'status',
            'comment',
        ]));

        return redirect()->route('hr.assignments.index')->with('success', 'อัปเดตงานเรียบร้อย');
    }

    /**
     * ลบงาน
     */
    public function destroy($id)
    {
        $assignment = Assignment::findOrFail($id);

        // ลบไฟล์จาก storage (ถ้ามี)
        if ($assignment->file_path && Storage::disk('public')->exists($assignment->file_path)) {
            Storage::disk('public')->delete($assignment->file_path);
        }

        $assignment->delete();

        return back()->with('success', 'ลบข้อมูลเรียบร้อยแล้ว');
    }


    public function showDetails($id)
    {
        $auth = auth('intern')->user() ?? auth('hr')->user();
        $userType = auth('intern')->check() ? 'intern' : 'hr';

        //  ป้องกันการเรียกใช้ id จาก null
        if (!$auth) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $sortOrder = request('sort', 'desc'); // ค่า default คือ 'desc'

        $assignment = Assignment::with([
            'comments' => function ($query) use ($sortOrder) {
                $query->whereNull('parent_id')
                    ->orderBy('created_at', $sortOrder);
            },
            'comments.replies',
            'comments.user',
            'comments.likesRelation' //  preload ความสัมพันธ์
        ])->findOrFail($id);

        $fileSize = null;

        if ($assignment->file_path && Storage::exists('public/' . $assignment->file_path)) {
            $bytes = Storage::size('public/' . $assignment->file_path);
            $fileSize = $bytes >= 1048576
                ? number_format($bytes / 1048576, 1) . ' MB'
                : number_format($bytes / 1024, 0) . ' KB';
        }

        return response()->json([
            'title' => $assignment->title,
            'start_time' => $assignment->start_time,
            'end_time' => $assignment->end_time,
            'status' => $assignment->status,
            'file_path' => $assignment->file_path,
            'original_file_name' => $assignment->original_file_name,
            'approval' => $assignment->approval,
            'file_size' => $fileSize,

            'comment_count' => $assignment->comments->reduce(function ($carry, $comment) {
                return $carry + 1 + $comment->replies->count();
            }, 0),

            'comments' => $assignment->comments->map(function ($comment) use ($auth, $userType) {
                $user = $comment->user;
                $avatar = $user?->avatar_url
                    ? (Str::startsWith($user->avatar_url, 'storage/')
                        ? asset($user->avatar_url)
                        : $user->avatar_url)
                    : asset('assets/img/user_sample.png');

                $createdAt = $comment->created_at
                    ? Carbon::parse($comment->created_at)->timezone('Asia/Bangkok')
                    : Carbon::now('Asia/Bangkok');

                $diffMins = Carbon::now('Asia/Bangkok')->diffInMinutes($createdAt);
                $diffHours = Carbon::now('Asia/Bangkok')->diffInHours($createdAt);
                $displayTime = $diffMins < 60
                    ? $createdAt->diffForHumans()
                    : ($diffHours < 24
                        ? $diffHours . ' hours ago'
                        : $createdAt->format('M j, Y H:i A'));

                //  เพิ่ม logic ตรวจว่า user เคย like/dislike ไหม
                $likedByUser = $comment->likesRelation
                    ->where('user_id', $auth->id)
                    ->where('user_type', $userType)
                    ->where('type', 'like')
                    ->isNotEmpty();

                $dislikedByUser = $comment->likesRelation
                    ->where('user_id', $auth->id)
                    ->where('user_type', $userType)
                    ->where('type', 'dislike')
                    ->isNotEmpty();

                return [
                    'id' => $comment->id,
                    'user' => $user ? $user->first_name . ' ' . $user->last_name : 'Unknown',
                    'avatar' => $avatar,
                    'comment' => $comment->comment,
                    'created_at' => $displayTime,
                    'likes' => $comment->likes,
                    'dislikes' => $comment->dislikes,
                    'liked_by_user' => $likedByUser,
                    'disliked_by_user' => $dislikedByUser,

                    'replies' => $comment->replies->map(function ($r) use ($auth, $userType) {
                        $rUser = $r->user;
                        $rAvatar = $rUser?->avatar_url
                            ? (Str::startsWith($rUser->avatar_url, 'storage/')
                                ? asset($rUser->avatar_url)
                                : $rUser->avatar_url)
                            : asset('assets/img/user_sample.png');

                        $createdAt = $r->created_at
                            ? Carbon::parse($r->created_at)->timezone('Asia/Bangkok')
                            : Carbon::now('Asia/Bangkok');

                        $diffMins = Carbon::now('Asia/Bangkok')->diffInMinutes($createdAt);
                        $diffHours = Carbon::now('Asia/Bangkok')->diffInHours($createdAt);
                        $displayTime = $diffMins < 60
                            ? $createdAt->diffForHumans()
                            : ($diffHours < 24
                                ? $diffHours . ' hours ago'
                                : $createdAt->format('M j, Y H:i A'));

                        $likedByUser = $r->likesRelation
                            ->where('user_id', $auth->id)
                            ->where('user_type', $userType)
                            ->where('type', 'like')
                            ->isNotEmpty();

                        $dislikedByUser = $r->likesRelation
                            ->where('user_id', $auth->id)
                            ->where('user_type', $userType)
                            ->where('type', 'dislike')
                            ->isNotEmpty();

                        return [
                            'id' => $r->id,
                            'user' => $rUser ? $rUser->first_name . ' ' . $rUser->last_name : 'Unknown',
                            'avatar' => $rAvatar,
                            'comment' => $r->comment,
                            'created_at' => $displayTime,
                            'likes' => $r->likes,
                            'dislikes' => $r->dislikes,
                            'liked_by_user' => $likedByUser,
                            'disliked_by_user' => $dislikedByUser,
                        ];
                    }),
                ];
            }),

        ]);
    }




    public function storeComment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'nullable|string|max:10000', //  เพิ่ม max เพื่อรองรับ tag รูป
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'parent_id' => 'nullable|integer|exists:assignment_comments,id',
        ]);

        $user = auth('intern')->user() ?? auth('hr')->user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $comment = $request->comment;

        //  ถ้ามีการแนบไฟล์ภาพ → บันทึกโดยตรง
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('public/comments');
            $url = Storage::url($path);

            //  แทรกรูปภาพใน comment HTML
            $comment .= "<br><img src=\"{$url}\" style=\"max-width:100%; border-radius: 4px;\">";
        }

        AssignmentComment::create([
            'assignment_id' => $id,
            'user_id' => $user->id,
            'user_type' => $user instanceof Intern ? 'intern' : 'hr',
            'comment' => $comment,
            'parent_id' => $request->parent_id,
        ]);

        return response()->json(['success' => true]);
    }


    public function showTimeSheet(Request $request)
    {
        $internId = Auth::guard('intern')->id();
        $application = Application::where('intern_id', $internId)->latest()->first();

        //  รับวันที่จาก query หรือใช้วันนี้เป็น default
        // $selectedDate = $request->query('date', now()->toDateString());



        // $assignments = Assignment::where('intern_id', $internId)
        //     ->where('due_date', $selectedDate)
        //     ->orderBy('start_time')
        //     ->get();

        // if ($request->has('search')) {
        //     $assignments = $assignments->filter(function ($task) use ($request) {
        //         return stripos($task->title, $request->search) !== false;
        //     });
        // }

        return view('intern.dashboard_after_approve.home_page_onboard_time_sheet', compact('application'));
    }
}
