<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\Intern;
use App\Models\Application;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LeaveController extends Controller
{
    /**
     * HR: แสดงรายการคำขอลาทั้งหมด
     */
    public function index()
    {
        $leaves = Leave::with('intern')->orderBy('date_from', 'desc')->get();
        return view('hr.leaves.index', compact('leaves'));
    }

    /**
     * Intern: แสดงฟอร์มยื่นขอลา
     */
    public function create()
    {
        return view('intern.leaves.create');
    }

    /**
     * Intern: บันทึกคำขอลา
     */
    public function store(Request $request)
    {
        $intern = Auth::guard('intern')->user();
        $application = $intern->applications()->latest()->first();
        $hrId = optional($application->program)->hr_account_id;

        if (!$hrId) {
            return back()->with('error', 'ไม่สามารถระบุ HR ของคุณได้');
        }

        $validated = $request->validate([
            'leave_type' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'time_start' => 'nullable|date_format:H:i',
            'time_end' => 'nullable|date_format:H:i',
            'reason' => 'nullable|string|max:1000',
        ]);

        $duration = \Carbon\Carbon::parse($validated['end_date'])
            ->diffInDays(\Carbon\Carbon::parse($validated['start_date'])) + 1;

        //  ทดสอบก่อน insert
        \Log::info('Creating leave:', [
            'intern_id' => $intern->id,
            'hr_account_id' => $hrId,
            'validated' => $validated,
            'duration' => $duration
        ]);

        // ✅ ลองล้อมด้วย try-catch
        try {
            Leave::create([
                'intern_id' => $intern->id,
                'hr_account_id' => $hrId,
                'leave_type' => $validated['leave_type'],
                'date_from' => $validated['start_date'],
                'date_to' => $validated['end_date'],
                'time_start' => $validated['time_start'],
                'time_end' => $validated['time_end'],
                'reason' => $validated['reason'],
                'duration_days' => $duration,
                'status' => 'pending',
            ]);

            return redirect()->back()->with('success', 'Leave submitted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage());
        }
    }

    /**
     * HR: ดูรายละเอียดคำขอลา
     */
    // public function show($id)
    // {
    //     $leave = Leave::with('intern')->findOrFail($id);
    //     return view('hr.leaves.show', compact('leave'));
    // }

    /**
     * HR: อนุมัติ/ปฏิเสธคำขอลา
     */
    public function update(Request $request, $id)
    {
        $intern = Auth::guard('intern')->user();
        $leave = Leave::where('intern_id', $intern->id)->where('id', $id)->firstOrFail();

        if ($leave->status !== 'pending') {
            return back()->with('error', 'Only pending requests can be edited.');
        }

        $validated = $request->validate([
            'leave_type' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'time_start' => 'nullable|date_format:H:i',
            'time_end' => 'nullable|date_format:H:i',
            'reason' => 'nullable|string|max:1000',
        ]);

        $duration = \Carbon\Carbon::parse($validated['end_date'])
            ->diffInDays(\Carbon\Carbon::parse($validated['start_date'])) + 1;

        $leave->update([
            'leave_type' => $validated['leave_type'],
            'date_from' => $validated['start_date'],
            'date_to' => $validated['end_date'],
            'time_start' => $validated['time_start'],
            'time_end' => $validated['time_end'],
            'reason' => $validated['reason'],
            'duration_days' => $duration,
        ]);

        return back()->with('success', 'Leave request has been updated.');
    }


    /**
     * HR: ลบคำขอลา (เช่น ลาผิด / บันทึกซ้ำ)
     */
    public function destroy($id)
    {
        $intern = Auth::guard('intern')->user();
        $leave = Leave::where('intern_id', $intern->id)->where('id', $id)->firstOrFail();

        if ($leave->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending requests can be cancelled.');
        }

        $leave->delete();

        return redirect()->back()->with('success', 'Leave cancelled.');
    }


    public function showLeave(Request $request)
    {
        $intern = Auth::guard('intern')->user();

        $query = $intern->leaves()->latest();

        $application = Application::with('program')
            ->where('intern_id', $intern->id)
            ->latest()
            ->first();

        $positionTitle = $application?->program?->title ?? 'Intern';

        //  หากมีการเลือกช่วงวันที่ ให้กรองช่วงนั้น
        if ($request->filled(['start', 'end'])) {
            $start = $request->input('start');
            $end = $request->input('end');

            $query->where(function ($q) use ($start, $end) {
                $q->whereBetween('date_from', [$start, $end])
                    ->orWhereBetween('date_to', [$start, $end])
                    ->orWhere(function ($q2) use ($start, $end) {
                        $q2->where('date_from', '<=', $start)
                            ->where('date_to', '>=', $end);
                    });
            });
        }

        $leaves = $query->get();

        //  ส่งค่า start/end กลับไปให้ View ใช้แสดง
        $startDate = $request->input('start');
        $endDate = $request->input('end');

        return view('intern.dashboard_after_approve.home_page_onboard_leave', compact('leaves', 'startDate', 'endDate', 'intern', 'positionTitle'));
    }

    // LeaveController.php
    // public function search(Request $request)
    // {
    //     $internId = Auth::guard('intern')->id();
    //     $query = $request->input('query');

    //     $leaves = Leave::where('intern_id', $internId)
    //         ->where(function ($q) use ($query) {
    //             $q->where('leave_type', 'LIKE', "%$query%")
    //                 ->orWhere('reason', 'LIKE', "%$query%")
    //                 ->orWhere('status', 'LIKE', "%$query%");
    //         })
    //         ->orderByDesc('created_at')
    //         ->get();

    //     return response()->json($leaves);
    // }
}
