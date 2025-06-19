<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Intern;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    /**
     * แสดงรายการ payroll ทั้งหมดของ intern
     */
    public function index()
    {
        $payrolls = Payroll::with('intern')
            ->where('hr_account_id', auth('hr')->id())
            ->orderBy('payment_date', 'desc')
            ->get();

        return view('hr.payrolls.index', compact('payrolls'));
    }

    /**
     * แสดงฟอร์มสร้าง payroll ใหม่
     */
    public function create()
    {
        $interns = Intern::all(); // หรือ filter เฉพาะ intern ที่ผ่านการ approve
        return view('hr.payrolls.create', compact('interns'));
    }

    /**
     * บันทึก payroll ใหม่
     */
    public function store(Request $request)
    {
        $request->validate([
            'intern_id' => 'required|exists:interns,id',
            'work_days_remote' => 'required|integer|min:0',
            'work_days_onsite' => 'required|integer|min:0',
            'total_amount' => 'required|numeric|min:0',
            'payment_status' => 'required|in:unpaid,paid',
            'payment_date' => 'nullable|date',
        ]);

        Payroll::create([
            'intern_id' => $request->intern_id,
            'hr_account_id' => auth('hr')->id(),
            'work_days_remote' => $request->work_days_remote,
            'work_days_onsite' => $request->work_days_onsite,
            'total_amount' => $request->total_amount,
            'payment_status' => $request->payment_status,
            'payment_date' => $request->payment_status === 'paid' ? now() : null,
        ]);

        return redirect()->route('hr.payrolls.index')->with('success', 'เพิ่มข้อมูล payroll แล้ว');
    }

    /**
     * แสดง payroll รายบุคคล
     */
    public function show($id)
    {
        $payroll = Payroll::with('intern')->findOrFail($id);
        return view('hr.payrolls.show', compact('payroll'));
    }

    /**
     * แสดงฟอร์มแก้ไข payroll
     */
    public function edit($id)
    {
        $payroll = Payroll::findOrFail($id);
        $interns = Intern::all();
        return view('hr.payrolls.edit', compact('payroll', 'interns'));
    }

    /**
     * อัปเดตข้อมูล payroll
     */
    public function update(Request $request, $id)
    {
        $payroll = Payroll::findOrFail($id);

        $request->validate([
            'work_days_remote' => 'required|integer|min:0',
            'work_days_onsite' => 'required|integer|min:0',
            'total_amount' => 'required|numeric|min:0',
            'payment_status' => 'required|in:unpaid,paid',
            'payment_date' => 'nullable|date',
        ]);

        $payroll->update([
            'work_days_remote' => $request->work_days_remote,
            'work_days_onsite' => $request->work_days_onsite,
            'total_amount' => $request->total_amount,
            'payment_status' => $request->payment_status,
            'payment_date' => $request->payment_status === 'paid' ? now() : null,
        ]);

        return redirect()->route('hr.payrolls.index')->with('success', 'อัปเดตข้อมูล payroll แล้ว');
    }

    /**
     * ลบข้อมูล payroll
     */
    public function destroy($id)
    {
        $payroll = Payroll::findOrFail($id);
        $payroll->delete();

        return redirect()->route('hr.payrolls.index')->with('success', 'ลบข้อมูล payroll แล้ว');
    }
}
