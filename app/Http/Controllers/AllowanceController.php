<?php

namespace App\Http\Controllers;

use App\Models\AllowanceSummary;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;


class AllowanceController extends Controller
{
    public function storeSummary(Request $request)
    {
        $intern = auth()->guard('intern')->user();
        $applicationId = $request->application_id;
        

        $summaries = $request->input('summaries', []);
        //  log ทั้ง array
        // Log::debug(' Incoming summaries:', $summaries);

        foreach ($summaries as $raw) {
            $data = json_decode($raw, true);
            $date = Carbon::createFromFormat('F Y', $data['label']);

            AllowanceSummary::updateOrCreate([
                'intern_id' => $intern->id,
                'application_id' => $applicationId,
                'year' => $date->year,
                'month' => $date->month,
            ], [
                'total_days' => $data['total_days'],
                'total_wfo_days' => $data['wfo_days'],
                'total_wfh_days' => $data['wfh_days'],
                'total_wfo_amount' => $data['wfo'],
                'total_wfh_amount' => $data['wfh'],
                'total_pay' => $data['total_pay'],
                'saved_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Allowance summary saved.');
    }
}
