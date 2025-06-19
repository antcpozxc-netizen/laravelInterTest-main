<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\InternProgramController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\TimesheetController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PackagePlanController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\SocialLoginController;
use App\Http\Controllers\InternForgotPasswordController;
use App\Http\Controllers\InternApplicationController;
use App\Http\Controllers\OrientationVideoController;
use App\Http\Controllers\InternProfileController;
use App\Http\Controllers\CommentLikeController;
use App\Http\Controllers\InternDocumentController;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\AllowanceController;
use App\Http\Controllers\FeedbackReportController;
use App\Http\Controllers\InternRuleAcceptanceController;
use App\Http\Controllers\OffboardController;

use App\Events\MyEvent;

use App\Models\InternProgram;

Route::get('/test-broadcast', function () {
    broadcast(new MyEvent('👋 ทดสอบจาก Laravel สำเร็จ!'));
    return 'Broadcast ถูกส่งแล้ว';
});

Route::get('/intern/notifications', function () {
    $intern = auth('intern')->user();
    return $intern->notifications; // ส่งข้อมูลทั้งหมด
});

// delete a specific notification for the intern
Route::delete('/intern/notifications/{id}', function ($id) {
    $intern = auth('intern')->user();

    return $intern->notifications()
        ->where('id', $id)
        ->delete()
        ? response()->json(['success' => true])
        : response()->json(['success' => false], 404);
});

// delete all notifications for the intern
Route::delete('/intern/notifications', function () {
    $intern = auth('intern')->user();

    return $intern->notifications()->delete()
        ? response()->json(['success' => true])
        : response()->json(['success' => false], 500);
})->middleware('auth:intern');


// routes/web.php
Route::post('/intern/notifications/{id}/mark-as-read', function ($id) {
    $intern = auth('intern')->user();
    $notification = $intern->notifications()->findOrFail($id);
    $notification->markAsRead();
    return response()->json(['success' => true]);
});


// หน้าแรก
Route::get('/', function () {
    return view('index');
})->name('home');

// intern pages
Route::prefix('intern')->group(function () {
    Route::get('/', function () {
        return view('intern.index');
    })->name('intern.home');

    // Program Page
    Route::get('/program', [ApplicationController::class, 'showProgramList'])->name('intern.program.index');

    Route::get('/application_search', [ApplicationController::class, 'search'])->name('intern.application.search');
    Route::get('/register', fn() => view('intern.register'))->name('intern.register.view');
    Route::get('/registration_successful', fn() => view('intern.registration_successful'))->name('intern.registration.success');
    Route::get('/login', fn() => view('intern.login'))->name('intern.login.view');

    Route::get('/forgot_pw', fn() => view('intern.forgot_pw'))->name('intern.forgot.password');
    Route::post('/forgot_pw/send-code', [InternForgotPasswordController::class, 'sendCode']);
    Route::post('/forgot_pw/verify-code', [InternForgotPasswordController::class, 'verifyCode']);
    Route::post('/forgot_pw/reset-password', [InternForgotPasswordController::class, 'resetPassword']);

    Route::get('/application_success/{id}', [ApplicationController::class, 'success'])->name('intern.application.success');
    Route::get('/apply/{programId}', [ApplicationController::class, 'create'])->name('intern.apply');
    // Intern Application Apply
    Route::post('/application', [ApplicationController::class, 'store'])->name('intern.application.store');

    Route::get('/status_view/{status}/{id}', [ApplicationController::class, 'viewStatus'])->name('intern.view_status');
    Route::post('/update_status', [ApplicationController::class, 'updateStatus'])->name('intern.update_status');


    Route::get('/request_internship_document_submission', fn() => view('intern.request_internship_document_submission'))->name('intern.documents.submit');
    Route::get('/success_login_register', fn() => view('intern.success_login_register'))->name('intern.success_login_register');



    // Route::get('/skill_test_form', fn() => view('intern.skill_test_form'))->name('intern.skill_test.form');
    Route::get('/skill_test_form/{task_id}', [DocumentController::class, 'showSkillTestForm'])->name('intern.skill_test.form');
    Route::post('/skill_test/submit/{application_task_id}', [DocumentController::class, 'submitSkillTestForm'])->name('intern.skill_test.submit');

    // Route::get('/presentation_form', fn() => view('intern.presentation_form'))->name('intern.presentation.form');
    // Route::get('/presentation_form/{application_task_id}', [DocumentController::class, 'showPresentationForm'])->name('intern.presentation.form');
    Route::get('/presentation_form/{task_id}', [DocumentController::class, 'showPresentationForm'])->name('intern.presentation.form');
    Route::post('/presentation/submit/{application_task_id}', [DocumentController::class, 'submitPresentation'])->name('intern.presentation.submit');

    // Route::get('/introduction_video', fn() => view('intern.introduction_video'))->name('intern.introduction.form');
    Route::get('/introduction_video/{task_id}', [DocumentController::class, 'showIntroduceVideoForm'])->name('intern.introduction_video.form');
    Route::post('/introduce_video/submit/{task_id}', [DocumentController::class, 'submitIntroduceVideoForm'])->name('intern.introduce_video.submit');
    Route::post('/task/update-status', [DocumentController::class, 'updateStatus'])->name('intern.update_status.video');

    // Route::get('/document_checklist', fn() => view('intern.document_checklist'))->name('intern.documents.checklist');
    Route::get('/document_checklist/{task_id}', [DocumentController::class, 'showDocumentCheckListForm'])->name('intern.document_checklist.form');
    Route::post('/document_checklist/submit/{task_id}', [DocumentController::class, 'submitDocumentChecklistForm'])->name('intern.document_checklist.submit');



    // Route::get('/internship_registration_form', fn() => view('intern.internship_registration_form'))->name('intern.registration.form');
    Route::get('/internship_registration_form/{task_id}', [DocumentController::class, 'showRegistrationForm'])->name('intern.internship_registration.form');
    Route::post('/internship_registration_form/submit/{task_id}', [DocumentController::class, 'submitRegistrationForm'])->name('intern.internship_registration.submit');

    Route::get('/request_internship_application_success', fn() => view('intern.request_internship_application_success'))->name('intern.application.request.success');

    Route::get('/pending_request_internship_application', [ApplicationController::class, 'pendingRequest'])->name('intern.pending_request');

    Route::get('/pending_request_internship_document', [ApplicationController::class, 'pendingDocumentRequest'])->name('intern.pending_document_request');

    Route::get('/pending_acceptance_terms', [ApplicationController::class, 'pendingTermsRequest'])->name('intern.pending_terms_request');

    Route::get('/pending_confirm', fn() => view('intern.pending_confirm'))->name('intern.pending_confirm');

    Route::get('/request_internship_document_pending', fn() => view('intern.request_internship_document_pending'))->name('intern.documents.pending');
    Route::get('/request_internship_document_submission', fn() => view('intern.request_internship_document_submission'))->name('intern.documents.submit');
    Route::get('/request_internship_document_submission_success', fn() => view('intern.request_internship_document_submission_success'))->name('intern.documents.submit.success');

    // Route::get('/document_from_university', fn() => view('intern.document_from_university'))->name('intern.documents.university');
    Route::get('/document_from_university/{task_id}', [DocumentController::class, 'showDocFromUniversity'])->name('intern.documents_university.form');
    Route::post('/document_from_university/submit/{application_task_id}', [DocumentController::class, 'submitDocFromUniversity'])->name('intern.documents_university.submit');

    Route::get('/acceptance_terms_form_fill/{task_id}', [DocumentController::class, 'showAcceptanceForm'])->name('intern.acceptance_terms.form');
    Route::post('/acceptance_terms_form_fill/submit/{application_task_id}', [DocumentController::class, 'submitAcceptanceForm'])->name('intern.acceptance_terms.submit');

    Route::get('/acceptance_terms_form', fn() => view('intern.acceptance_terms_form'))->name('intern.acceptance.form');
    Route::get('/acceptance_terms_form_success', fn() => view('intern.acceptance_terms_form_success'))->name('intern.acceptance.form.success');

    Route::get('/pending_success', fn() => view('intern.pending_success'))->name('intern.status.pending_success');
    Route::get('/success_login_register', fn() => view('intern.success_login_register'))->name('intern.success_login_register');


    // Intern Dashboard (before apply)
    Route::middleware(['auth:intern'])->group(function () {
        Route::get('/home_page_dashboard_before_approve', [InternApplicationController::class, 'showHomePageBeforeLogin'])->name('intern.dashboard.before_approve.home');
        Route::get('/home_page_dashboard_before_approve_program', [InternApplicationController::class, 'showDashboardBeforeApprove'])->name('intern.dashboard.before_approve');
        Route::get('/apply-auth/{programId}', [InternApplicationController::class, 'createWithAuth'])->name('intern.apply-auth');
        Route::post('/application-auth', [InternApplicationController::class, 'store'])->name('intern.application-auth.store');
        Route::get('/application-auth_success/{id}', [InternApplicationController::class, 'success'])->name('intern.application-auth.success');
        Route::get('/home_page_dashboard_before_approve_application_search', [InternApplicationController::class, 'search'])->name('intern.dashboard.before_approve.application_search');
        Route::get('/status-auth_view/{status}/{id}', [InternApplicationController::class, 'viewStatus'])->name('intern.view-auth_status');
        Route::post('/update-auth_status', [InternApplicationController::class, 'updateStatus'])->name('intern.update-auth_status');

        Route::post('/submit_request_application-auth', [InternApplicationController::class, 'submitRequestApplication'])->name('intern.application-auth.request.submit');
        Route::get('/request_application_success', fn() => view('intern.dashboard_before_approve.request_application_success'))->name('intern.application-auth.request.success');
        Route::get('/pending_application', [InternApplicationController::class, 'pendingRequest'])->name('intern.pending-auth_request');

        // document
        // skill_test
        Route::get('/dashboard_skill_test_form/{task_id}', [InternDocumentController::class, 'showSkillTestForm'])->name('intern.skill_test-auth.form');
        Route::post('/dashboard_skill_test/submit/{application_task_id}', [InternDocumentController::class, 'submitSkillTestForm'])->name('intern.skill_test-auth.submit');

        // presentation
        Route::get('/dashboard_presentation_form/{task_id}', [InternDocumentController::class, 'showPresentationForm'])->name('intern.presentation-auth.form');
        Route::post('/dashboard_presentation/submit/{application_task_id}', [InternDocumentController::class, 'submitPresentation'])->name('intern.presentation-auth.submit');

        // introduction_video
        Route::get('/dashboard_introduction_video/{task_id}', [InternDocumentController::class, 'showIntroduceVideoForm'])->name('intern.introduction_video-auth.form');
        Route::post('/dashboard_introduce_video/submit/{task_id}', [InternDocumentController::class, 'submitIntroduceVideoForm'])->name('intern.introduce_video-auth.submit');
        Route::post('/task/update-auth_status', [InternDocumentController::class, 'updateStatus'])->name('intern.update-auth_status.video');

        // document_checklist
        Route::get('/dashboard_document_checklist/{task_id}', [InternDocumentController::class, 'showDocumentCheckListForm'])->name('intern.document_checklist-auth.form');
        Route::post('/dashboard_document_checklist/submit/{task_id}', [InternDocumentController::class, 'submitDocumentChecklistForm'])->name('intern.document_checklist-auth.submit');

        // registration_form
        Route::get('/dashboard_internship_registration_form/{task_id}', [InternDocumentController::class, 'showRegistrationForm'])->name('intern.internship_registration-auth.form');
        Route::post('/dashboard_internship_registration_form/submit/{task_id}', [InternDocumentController::class, 'submitRegistrationForm'])->name('intern.internship_registration-auth.submit');

        // step 3
        Route::post('/submit_request_document-auth', [InternApplicationController::class, 'submitRequestDocument'])->name('intern.application-auth.document.submit');
        Route::get('/request_document_success', fn() => view('intern.dashboard_before_approve.request_internship_document_success'))->name('intern.documents-auth.submit.success');
        Route::get('/pending_document', [InternApplicationController::class, 'pendingDocumentRequest'])->name('intern.pending-auth_document_request');

        Route::get('/dashboard_document_from_university/{task_id}', [InternDocumentController::class, 'showDocFromUniversity'])->name('intern.documents_university-auth.form');
        Route::post('/dashboard_document_from_university/submit/{application_task_id}', [InternDocumentController::class, 'submitDocFromUniversity'])->name('intern.documents_university-auth.submit');

        // step4
        Route::post('/submit_acceptance_terms-auth', [InternApplicationController::class, 'submitAcceptanceTerms'])->name('intern.application-auth.terms.submit');
        Route::get('/reruest_acceptance_term_success', fn() => view('intern.dashboard_before_approve.reruest_acceptance_term_success'))->name('intern.acceptance-auth.form.success');
        Route::get('/pending_acceptance_term', [InternApplicationController::class, 'pendingTermsRequest'])->name('intern.pending-auth_terms_request');

        Route::get('/dashboard_acceptance_terms_form_fill/{task_id}', [InternDocumentController::class, 'showAcceptanceForm'])->name('intern.acceptance_terms-auth.form');
        Route::post('/dashboard_acceptance_terms_form_fill/submit/{application_task_id}', [InternDocumentController::class, 'submitAcceptanceForm'])->name('intern.acceptance_terms-auth.submit');

        // step5
        Route::get('/pending_success', fn() => view('intern.dashboard_before_approve.pending_success'))->name('intern.pending-auth_success');
    });

    // Intern Dashboard (after apply)
    Route::middleware(['auth:intern'])->group(function () {
        Route::get('/home_page_onboard', [InternApplicationController::class, 'showOnboardHomePage'])->name('intern.dashboard.after_approve.onboard.home');
        Route::get('/onboard', [InternApplicationController::class, 'showOnboardPage'])->name('intern.dashboard.after_approve.onboard');
        Route::post('/orientation/confirm', [InternApplicationController::class, 'confirm'])->name('intern.orientation.confirm');


        Route::get('/orientation', [OrientationVideoController::class, 'show'])->name('intern.orientation.index');
        Route::post('/orientation', [OrientationVideoController::class, 'upload'])->name('intern.orientation.upload');

        Route::get('/intern_profile', [InternProfileController::class, 'showProfile'])->name('intern.profile.index');
        Route::get('/edit_profile', [InternProfileController::class, 'showEditProfile'])->name('intern.edit_profile.show');
        Route::post('/update_profile', [InternProfileController::class, 'update'])->name('intern.profile.update');
        Route::get('/delete_profile', [InternProfileController::class, 'destroy'])->name('intern.profile.delete');

        Route::get('/home_page_onboard_assignment_task', [AssignmentController::class, 'showAssignment'])->name('intern.assignment.show');
        Route::post('/assignments/submit', [AssignmentController::class, 'store'])->name('intern.assignments.store');
        Route::delete('/assignments/{id}', [AssignmentController::class, 'destroy'])->name('intern.assignment.destroy');

        Route::get('/api/assignments/{id}', [AssignmentController::class, 'showDetails'])->name('intern.assignment.details');
        Route::post('/assignments/{id}/comments', [AssignmentController::class, 'storeComment']);

        Route::post('/comments/{id}/like', [CommentLikeController::class, 'like'])->name('comments.like');
        Route::post('/comments/{id}/dislike', [CommentLikeController::class, 'dislike'])->name('comments.dislike');

        Route::get('/home_page_onboard_time_sheet', [TimesheetController::class, 'internTimesheet'])->name('intern.attendance');
        Route::post('/attendance', [TimesheetController::class, 'submitTimesheet'])->name('intern.timesheet.submit');

        Route::get('/home_page_onboard_leave', [LeaveController::class, 'showLeave'])->name('intern.leave.show');
        Route::post('/leaves/store', [LeaveController::class, 'store'])->name('intern.leave.store');
        // intern.leave.destroy สำหรับยกเลิก (ลบ)
        Route::delete('/leaves/{id}', [LeaveController::class, 'destroy'])->name('intern.leave.destroy');
        // intern.leave.update สำหรับแก้ไขใบลา
        Route::put('/leave/{id}', [LeaveController::class, 'update'])->name('intern.leave.update');


        Route::get('/home_page_onboard_report', [DailyReportController::class, 'index'])->name('intern.report.index');
        Route::post('/daily-reports', [DailyReportController::class, 'store'])->name('intern.daily_reports.store');
        Route::get('/reports/{report}/files', [DailyReportController::class, 'getFiles']);
        Route::delete('/reports/{report}', [DailyReportController::class, 'destroy'])->name('intern.reports.destroy');
        Route::post('/allowance-summary/save', [AllowanceController::class, 'storeSummary'])->name('intern.allowance_summary.save');
        Route::post('/feedback-report/save', [FeedbackReportController::class, 'store'])->name('intern.feedback.save');


        Route::get('/home_page_onboard_supervisor', [SupervisorController::class, 'index'])->name('intern.supervisor.index');

        Route::get('/home_page_onboard_rules_policies', [InternRuleAcceptanceController::class, 'index'])->name('intern.rules_policies.index');
        // POST สำหรับกดยอมรับแต่ละหมวด
        Route::post('/rules/accept', [InternRuleAcceptanceController::class, 'accept']);

        // POST สำหรับกดยืนยัน Submit เอกสาร
        Route::post('/rules/submit', [InternRuleAcceptanceController::class, 'submitDocuments'])->name('intern.rules.submit');


        Route::get('/home_page_onboard_offboard', [OffboardController::class, 'index'])->name('intern.offboard.index');
        Route::post('/offboard/store', [OffboardController::class, 'store'])->name('intern.offboard.store');

        Route::get('/home_page_onboard_manual', fn() => view('intern.dashboard_after_approve.home_page_onboard_manual'))->name('intern.manual.index');
    });

    // Intern Register/Login
    Route::post('/register', [AuthController::class, 'internRegister'])->name('intern.register.submit');
    Route::post('/login', [AuthController::class, 'internLogin'])->name('intern.login.submit');


    // Intern Document submit
    Route::post('/submit_request_application', [ApplicationController::class, 'submitRequestApplication'])->name('intern.application.request.submit');
    Route::post('/submit_request_document', [ApplicationController::class, 'submitRequestDocument'])->name('intern.application.document.submit');
    Route::post('/submit_acceptance_terms', [ApplicationController::class, 'submitAcceptanceTerms'])->name('intern.application.terms.submit');
});

// 🔐 Social Login
Route::get('/auth/google', [SocialLoginController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/auth/google/callback', [SocialLoginController::class, 'handleGoogleCallback']);

Route::get('/auth/facebook', [SocialLoginController::class, 'redirectToFacebook'])->name('login.facebook');
Route::get('/auth/facebook/callback', [SocialLoginController::class, 'handleFacebookCallback']);

// HR Pages
Route::prefix('hr')->group(function () {
    Route::get('/', fn() => view('hr.index'))->name('hr.home');
    Route::get('/register', fn() => view('hr.register'))->name('hr.register.view');
    Route::get('/login', fn() => view('hr.login'))->name('hr.login.view');
    Route::get('/assignment_sheet', fn() => view('hr.assignment_sheet'))->name('hr.assignment_sheet');
    Route::get('/calendar', fn() => view('hr.calendar'))->name('hr.calendar');
    Route::get('/dashboard', function () {
        $hrAccount = Auth::guard('hr')->user();
        return view('hr.dashboard', [
            'hr_name' => $hrAccount->first_name . ' ' . $hrAccount->last_name,
            'hr_email' => $hrAccount->email
        ]);
    })->middleware('auth:hr')->name('hr.dashboard');
    Route::get('/candidates', fn() => view('hr.candidates'))->name('hr.candidates');
    Route::get('/interns', fn() => view('hr.interns'))->name('hr.interns');
    Route::get('/offboard', fn() => view('hr.offboard'))->name('hr.offboard');
    Route::get('/payroll', fn() => view('hr.payroll'))->name('hr.payroll');
    Route::get('/program', fn() => view('hr.program'))->name('hr.program');
    Route::get('/registration_successful', fn() => view('hr.registration_successful'))->name('hr.registration.success');
    Route::get('/report', fn() => view('hr.report'))->name('hr.report');
    Route::get('/storage', fn() => view('hr.storage'))->name('hr.storage');
    Route::get('/test_forms', fn() => view('hr.test_forms'))->name('hr.test_forms');
    Route::get('/time_attendance', fn() => view('hr.time_attendance'))->name('hr.time_attendance');

    Route::post('/register', [AuthController::class, 'register'])->name('hr.register.submit');
    Route::post('/login', [AuthController::class, 'login'])->name('hr.login.submit');
});

// HR Logout
Route::post('/hr/logout', function () {
    Auth::guard('hr')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/hr/login');
})->name('hr.logout');

// Admin Auth
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login.view');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', function () {
    Auth::guard('admin')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/admin/login');
})->name('admin.logout');

Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
});


// Intern Logout
Route::post('/intern/logout', function () {
    Auth::guard('intern')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/intern');
})->name('intern.logout');


// ------------------------
// HR Routes
// ------------------------
Route::middleware(['auth:hr'])->prefix('hr')->name('hr.')->group(function () {
    Route::resource('intern-programs', InternProgramController::class);
    Route::resource('assignments', AssignmentController::class);
    Route::resource('payrolls', PayrollController::class);
    Route::resource('package-plans', PackagePlanController::class);
    Route::resource('supervisors', SupervisorController::class);
    Route::resource('leaves', LeaveController::class)->only(['index', 'show', 'update', 'destroy']);
});

// ------------------------
// Intern Routes
// ------------------------
// Route::middleware(['auth:intern'])->prefix('intern')->name('intern.')->group(function () {
//     Route::resource('applications', ApplicationController::class);
//     Route::resource('documents', DocumentController::class);
//     Route::resource('timesheets', TimesheetController::class);
//     Route::resource('leaves', LeaveController::class)->only(['create', 'store']);
// });


// ------------------------
// Intern Post Routes
// ------------------------
// Route::middleware(['auth:intern'])->prefix('intern')->name('intern.')->group(function () {
//     Route::post('/application', [ApplicationController::class, 'store'])->name('application.store');
//     Route::post('/document', [DocumentController::class, 'store'])->name('document.store');
//     Route::post('/timesheet', [TimesheetController::class, 'store'])->name('timesheet.store');
//     Route::post('/leave', [LeaveController::class, 'store'])->name('leave.store');
// });