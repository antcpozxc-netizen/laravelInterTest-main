<?php

namespace App\Http\Controllers;

use App\Models\PackagePlan;
use Illuminate\Http\Request;

class PackagePlanController extends Controller
{
    /**
     * แสดงแพ็กเกจทั้งหมดของ HR คนนี้
     */
    public function index()
    {
        $plans = PackagePlan::where('hr_account_id', auth('hr')->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('hr.package_plans.index', compact('plans'));
    }

    /**
     * แสดงฟอร์มสมัครแพ็กเกจใหม่
     */
    public function create()
    {
        return view('hr.package_plans.create');
    }

    /**
     * บันทึกการสมัครแพ็กเกจใหม่
     */
    public function store(Request $request)
    {
        $request->validate([
            'plan_type' => 'required|in:free,standard,premium',
            'price' => 'required|numeric|min:0',
            'duration_months' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        PackagePlan::create([
            'hr_account_id' => auth('hr')->id(),
            'plan_type' => $request->plan_type,
            'price' => $request->price,
            'duration_months' => $request->duration_months,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'active',
        ]);

        return redirect()->route('hr.package-plans.index')->with('success', 'สมัครแพ็กเกจใหม่เรียบร้อยแล้ว');
    }

    /**
     * แสดงรายละเอียดแพ็กเกจเดียว
     */
    public function show($id)
    {
        $plan = PackagePlan::findOrFail($id);
        return view('hr.package_plans.show', compact('plan'));
    }

    /**
     * แสดงฟอร์มแก้ไขแพ็กเกจ
     */
    public function edit($id)
    {
        $plan = PackagePlan::findOrFail($id);
        return view('hr.package_plans.edit', compact('plan'));
    }

    /**
     * อัปเดตข้อมูลแพ็กเกจ
     */
    public function update(Request $request, $id)
    {
        $plan = PackagePlan::findOrFail($id);

        $request->validate([
            'plan_type' => 'required|in:free,standard,premium',
            'price' => 'required|numeric|min:0',
            'duration_months' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,expired',
        ]);

        $plan->update($request->only([
            'plan_type', 'price', 'duration_months',
            'start_date', 'end_date', 'status',
        ]));

        return redirect()->route('hr.package-plans.index')->with('success', 'อัปเดตแพ็กเกจเรียบร้อย');
    }

    /**
     * ลบแพ็กเกจ (กรณีทดลองหรือยกเลิก)
     */
    public function destroy($id)
    {
        $plan = PackagePlan::findOrFail($id);
        $plan->delete();

        return redirect()->route('hr.package-plans.index')->with('success', 'ลบแพ็กเกจเรียบร้อย');
    }
}
