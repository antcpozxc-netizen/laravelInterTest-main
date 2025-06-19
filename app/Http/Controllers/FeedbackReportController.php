<?php

namespace App\Http\Controllers;

use App\Models\FeedbackReport;
use Illuminate\Http\Request;

class FeedbackReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    // app/Http/Controllers/FeedbackReportController.php

    public function store(Request $request)
    {
        $intern = auth()->guard('intern')->user();
        $applicationId = $request->input('application_id');
        $type = $request->input('feedback_type'); // 'week_1' หรือ 'month_1'

        //  Validate ก่อนบันทึก
        $request->validate([
            'question_1' => 'required|string',
            'question_2' => 'required|string',
            'question_3' => 'required|string',
        ]);

        //  บันทึกหรืออัปเดต
        FeedbackReport::updateOrCreate(
            [
                'intern_id' => $intern->id,
                'application_id' => $applicationId,
                'feedback_type' => $type,
            ],
            [
                'question_1' => $request->input('question_1'),
                'question_2' => $request->input('question_2'),
                'question_3' => $request->input('question_3'),
                'status' => 'done',
                'submitted_at' => now(),
            ]
        );

        return back()->with('success', 'Feedback submitted.');
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
