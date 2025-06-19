<?php

namespace App\Http\Controllers;

use App\Models\InternRuleAcceptance;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InternRuleAcceptanceController extends Controller
{
    public function index()
    {
        $intern = Auth::guard('intern')->user();

        // โปรแกรมล่าสุดของ Intern นี้
        $application = Application::with('program')
            ->where('intern_id', $intern->id)
            ->where('status', 'success')
            ->latest()
            ->first();

        $hasAccepted = DB::table('intern_rule_acceptances')
            ->where('intern_id', $intern->id)
            ->exists();

        $ruleAcceptance = InternRuleAcceptance::where('intern_id', $intern->id)->first();

        return view('intern.dashboard_after_approve.home_page_onboard_rules_policies', compact(
            'intern',
            'application',
            'hasAccepted',
            'ruleAcceptance'
        ));
    }


    public function accept(Request $request)
    {
        $internId = Auth::guard('intern')->id();

        // ✅ ดึงชื่อฟิลด์ที่ต้องการอัปเดตจาก request
        $field = $request->input('field');

        // ✅ ตรวจสอบว่า field ที่รับมาถูกต้องหรือไม่
        if (!in_array($field, [
            'accepted_intern_work',
            'accepted_other_regulations',
            'accepted_data_protection',
            'accepted_final_policy'
        ])) {
            return response()->json(['error' => 'Invalid field'], 400);
        }

        // ✅ ตรวจสอบว่า intern มี application ที่ผ่านแล้วหรือยัง
        $application = Application::where('intern_id', $internId)
            ->where('status', 'success')
            ->latest()
            ->first();

        if (!$application) {
            return response()->json(['error' => 'No approved application found.'], 403);
        }

        // ✅ บันทึกหรืออัปเดตค่า field ที่ยอมรับ พร้อมกับ application_id
        InternRuleAcceptance::updateOrCreate(
            [
                'intern_id' => $internId,
                'application_id' => $application->id, // WHERE เงื่อนไข
            ],
            [
                'application_id' => $application->id, // ต้องใส่ใน values ด้วย
                $field => true,                       // อัปเดต field ที่ส่งมา
            ]
        );

        return response()->json(['success' => true]);
    }


    //  Submit เอกสาร
    public function submitDocuments(Request $request)
    {

        $internId = auth('intern')->id();

        // ✅ ตรวจสอบว่า intern มี application ที่ผ่านแล้วหรือไม่
        $application = Application::where('intern_id', $internId)
            ->where('status', 'success')
            ->latest()
            ->first();
        // dd([
        //     'intern_id' => $internId,
        //     'application_id' => $application->id,
        // ]);

        if (!$application) {
            return redirect()->back()->with('error', 'You must have an approved application before submitting documents.');
        }

        // ✅ ดำเนินการ validation ต่อไป
        $request->validate([
            'accepted_intern_work' => 'required|in:1',
            'accepted_other_regulations' => 'required|in:1',
            'accepted_data_protection' => 'required|in:1',
            'accepted_final_policy' => 'required|in:1',
            'id_card_file' => 'required|file|mimes:pdf|max:10240',
            'bank_account_file' => 'required|file|mimes:pdf|max:10240',
        ]);

        InternRuleAcceptance::where('intern_id', $internId)
            ->whereNull('application_id')
            ->delete();

        // ✅ อัปเดตหรือสร้าง InternRuleAcceptance
        InternRuleAcceptance::updateOrCreate(
            [
                'intern_id' => $internId,
                'application_id' => $application->id,
            ],
            [
                'application_id' => $application->id, // ✅ ซ้ำอีกครั้งใน values
                'accepted_intern_work' => true,
                'accepted_other_regulations' => true,
                'accepted_data_protection' => true,
                'accepted_final_policy' => true,
                'uploaded_id_card' => true,
                'uploaded_bank_account' => true,
                'submitted_at' => now(),
            ]
        );



        // ✅ เก็บไฟล์
        if ($request->hasFile('id_card_file')) {
            $request->file('id_card_file')->storeAs("interns/{$internId}", 'id_card.pdf', 'public');
        }

        if ($request->hasFile('bank_account_file')) {
            $request->file('bank_account_file')->storeAs("interns/{$internId}", 'bank_account.pdf', 'public');
        }

        return redirect()->back()->with('success', 'Submitted successfully.');
    }
}
