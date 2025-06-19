<?php

namespace App\Http\Controllers;

use App\Models\InternProgram;
use Illuminate\Http\Request;

class InternProgramController extends Controller
{
    // 🔹 1. แสดงรายการโปรแกรมฝึกงานทั้งหมด
    public function index()
    {
        $hrId = auth('hr')->id();
        $programs = InternProgram::where('hr_account_id', $hrId)->latest()->get();

        return view('hr.intern_programs.index', compact('programs'));
    }

    // 🔹 2. แสดงฟอร์มสร้างโปรแกรมใหม่
    public function create()
    {
        return view('hr.intern_programs.create');
    }

    // 🔹 3. บันทึกโปรแกรมใหม่ลง DB
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'location' => 'required',
            'open_date' => 'required|date',
            'close_date' => 'required|date|after_or_equal:open_date',
            'total_positions' => 'required|integer|min:1',
            'category' => 'required|string|max:100',
        ]);

        InternProgram::create([
            'hr_account_id' => auth('hr')->id(),
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'open_date' => $request->open_date,
            'close_date' => $request->close_date,
            'total_positions' => $request->total_positions,
            'category' => $request->category,
            'status' => 'open',
        ]);

        return redirect()->route('hr.intern-programs.index')->with('success', 'สร้างโปรแกรมฝึกงานสำเร็จ');
    }

    // 🔹 4. แสดงรายละเอียดโปรแกรมฝึกงาน
    public function show($id)
    {
        $program = InternProgram::findOrFail($id);
        return view('hr.intern_programs.show', compact('program'));
    }

    // 🔹 5. แสดงฟอร์มแก้ไขโปรแกรม
    public function edit($id)
    {
        $program = InternProgram::findOrFail($id);
        return view('hr.intern_programs.edit', compact('program'));
    }

    // 🔹 6. อัปเดตข้อมูลโปรแกรมฝึกงาน
    public function update(Request $request, $id)
    {
        $program = InternProgram::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'location' => 'required',
            'open_date' => 'required|date',
            'close_date' => 'required|date|after_or_equal:open_date',
            'total_positions' => 'required|integer|min:1',
            'category' => 'required|string|max:100',
            'status' => 'required|in:open,paused,closed',
        ]);

        $program->update($request->only([
            'title',
            'description',
            'location',
            'open_date',
            'close_date',
            'total_positions',
            'category',
            'status',
        ]));

        return redirect()->route('hr.intern-programs.index')->with('success', 'อัปเดตโปรแกรมเรียบร้อยแล้ว');
    }

    // 🔹 7. ลบโปรแกรมฝึกงาน
    public function destroy($id)
    {
        $program = InternProgram::findOrFail($id);
        $program->delete();

        return redirect()->route('hr.intern-programs.index')->with('success', 'ลบโปรแกรมฝึกงานสำเร็จ');
    }

    // public function apply($programId)
    // {
    //     $program = InternProgram::findOrFail($programId);
    //     return view('intern.apply_form', compact('program'));
    // }
}
