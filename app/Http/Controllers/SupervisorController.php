<?php

namespace App\Http\Controllers;

use App\Models\Supervisor;
use App\Models\Intern;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SupervisorController extends Controller
{
    /**
     * แสดงรายการพี่เลี้ยงทั้งหมด
     */
    public function index()
    {

        $internId = Auth::guard('intern')->id();
        // $application = Application::where('intern_id', $internId)->latest()->first();

        $supervisor = Supervisor::where('intern_id', $internId)->first();

        $fullName = null;
        if ($supervisor) {
            $fullName = $supervisor->first_name . ' ' . Str::substr($supervisor->last_name, 0, 1) . '.';
        }

        return view('intern.dashboard_after_approve.home_page_onboard_supervisor', compact('supervisor', 'fullName'));
    }

    /**
     * แสดงฟอร์มเพิ่มพี่เลี้ยงใหม่
     */
    public function create()
    {
        $interns = Intern::all(); // อาจกรอง intern เฉพาะที่อยู่ภายใต้ HR นี้
        return view('hr.supervisors.create', compact('interns'));
    }

    /**
     * บันทึกข้อมูลพี่เลี้ยงใหม่
     */
    public function store(Request $request)
    {
        $request->validate([
            'intern_id' => 'required|exists:interns,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        Supervisor::create([
            'hr_account_id' => auth('hr')->id(),
            'intern_id' => $request->intern_id,
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('hr.supervisors.index')->with('success', 'เพิ่มพี่เลี้ยงเรียบร้อย');
    }

    /**
     * แสดงรายละเอียดพี่เลี้ยงรายคน
     */
    public function show($id)
    {
        $supervisor = Supervisor::with('intern')->findOrFail($id);
        return view('hr.supervisors.show', compact('supervisor'));
    }

    /**
     * แสดงฟอร์มแก้ไขข้อมูลพี่เลี้ยง
     */
    public function edit($id)
    {
        $supervisor = Supervisor::findOrFail($id);
        $interns = Intern::all();
        return view('hr.supervisors.edit', compact('supervisor', 'interns'));
    }

    /**
     * อัปเดตข้อมูลพี่เลี้ยง
     */
    public function update(Request $request, $id)
    {
        $supervisor = Supervisor::findOrFail($id);

        $request->validate([
            'intern_id' => 'required|exists:interns,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $supervisor->update($request->only(['intern_id', 'name', 'email']));

        return redirect()->route('hr.supervisors.index')->with('success', 'อัปเดตข้อมูลพี่เลี้ยงเรียบร้อย');
    }

    /**
     * ลบข้อมูลพี่เลี้ยง
     */
    public function destroy($id)
    {
        $supervisor = Supervisor::findOrFail($id);
        $supervisor->delete();

        return redirect()->route('hr.supervisors.index')->with('success', 'ลบข้อมูลพี่เลี้ยงเรียบร้อย');
    }
}
