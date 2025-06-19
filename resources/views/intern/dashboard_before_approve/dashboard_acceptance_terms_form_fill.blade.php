@extends('layouts.dashboard_before_approve.internLayout')

@php
use Illuminate\Support\Str;

$intern = Auth::guard('intern')->user();
// ✅ ดึงรูปจาก local ถ้า provider ไม่ใช่ 'local', else fallback
if ($intern->avatar_url) {
// ถ้าเป็นรูปจาก storage (มี 'storage/' อยู่ใน path) → ให้ใช้ asset()
$avatarUrl = Str::startsWith($intern->avatar_url, 'storage/')
? asset($intern->avatar_url)
: $intern->avatar_url;
} else {
// fallback กรณีไม่มี avatar_url
$avatarUrl = asset('assets/img/user_sample.png');
}
@endphp

@section('styles')
<style>
    .input-group-text {
        background-color: #474bc2;
    }

    body {
        background-color: #ffffff;
        font-family: Arial, sans-serif;
    }

    .sidebar {
        background-color: #eef3fb;
        border-radius: 4px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        height: 100%;
        /* Make the sidebar height equal to the viewport height */
        position: fixed;
        /* Fix the sidebar position */
        top: 0;
        left: 0;

    }

    .sidebar .menu-item {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-left: 10px;
        margin-bottom: 20px;
        color: #000;
        text-decoration: none;
        font-weight: bold;

    }

    .menu-item i {
        width: 20px;
        height: 20px;
        color: black;
    }



    .profile-card {
        display: flex;
        align-items: center;
        background-color: #D1D1F0;
        padding: 10px;
        border-radius: 10px;
        gap: 15px;
    }

    .profile-photo {
        width: 50px;
        height: 50px;
        border-radius: 50%;
    }

    .text-container {
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        justify-content: space-between;
    }

    .name {
        font-size: 16px;
        font-weight: bold;
        margin: 0;
    }

    .badge {
        width: fit-content;
        border-radius: 4px;
        background-color: #B1BBE7;
        color: black;
    }

    .action-icon {
        background-color: white;
        font-size: 24px;
        cursor: pointer;
        border-radius: 4px;
        padding: 0 3px;
    }

    .profile-upload-label {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }

    .profile-upload-label:hover .profile-photo {
        opacity: 0.8;
    }

    .profile-card img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
    }

    .content {
        padding: 20px;
    }

    .card {
        border: none;
        border-radius: 4px;
        background-color: #eef3fb;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        padding: 20px;
        margin-bottom: 20px;
    }

    .card .btn {
        background-color: #474BC2;
        color: #FFFFFF;
        font-weight: bold;
        border: none;
        border-radius: 4px;
        padding: 10px 20px;
        width: 150px;
        height: 50px;
    }

    .card .btn:hover {
        background-color: #6C77D9;
    }

    .my-board img {
        width: 80px;
        margin-bottom: 20px;
    }

    .my-board p {
        font-size: 16px;
        font-weight: bold;
        margin: 0;
    }

    .my-board small {
        color: #888;
    }

    .navbar {
        background-color: #FFFFFF;
        padding: 15px 20px;
        font-size: 16px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .navbar .navbar-brand {
        font-size: 24px;
        color: #323438;
        font-weight: bold;
    }

    .navbar .nav-item {
        text-decoration: none;
        color: #323438;
        font-weight: bold;
        transition: color 0.3s;
    }



    .navbar .dropdown-toggle {
        font-size: 16px;
        color: #323438;
        font-weight: bold;
    }



    .navbar .bi-bell {
        color: #323438;
        transition: color 0.3s;
    }



    .navbar .profile-icon img {
        transition: opacity 0.3s;
    }

    .navbar .profile-icon img:hover {
        opacity: 0.8;
    }

    .navbar .nav-items {
        display: flex;
        align-items: center;
    }

    .navbar .nav-items .nav-item {
        margin-left: 20px;
    }

    .application-link {
        position: relative;
        padding: 20px;
    }

    .application-link::after {
        content: "";
        position: absolute;
        right: -10px;
        top: 50%;
        /* Center the border vertically */
        transform: translateY(-50%);
        height: 20px;
        /* Set the height of the border */
        width: 1px;
        /* Set the width of the border */
        background-color: #000;
        /* Border color */
    }

    .menu-item.active {
        background-color: #474BC2;
        padding: 4px;
        color: white;
        border-radius: 4px;

    }

    .menu-item.active i {
        color: white;
        /* Ensure icon color is white when active */
        margin: 4px;
    }


    .application_info_container {
        width: auto;
        background-color: #d1d1f0;
        margin: auto;
        margin-top: 100px;
        padding: 30px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        border-radius: 5px;
        position: relative;
    }

    .info-row {
        width: 100%;
        display: flex;
        justify-content: space-around;
        margin-bottom: 10px;
    }

    .info-card {
        width: 100%;
        padding: 20px;

    }

    .outer-circle {
        background-color: #FFFFFF;
        border-radius: 50%;
        width: 150px;
        height: 150px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 5px;

        position: absolute;
        top: 0;
        left: 50px;
        transform: translate(10%, -50%);

    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .btn {
        background-color: #d1d1f0;
        color: black;
        border-radius: 0px;
        border: none;
    }


    .select_button {
        background-color: white;
        color: black;
        border: 1px solid black;
        border-radius: 4px;
    }

    .topic {
        margin: 10px 0;
    }

    .duedate {
        font-size: 12px;
    }

    .input-group-text {
        background-color: #474bc2;
    }

    .form-control {
        border: 1px solid black;
        box-shadow: none;
    }

    .form-control:focus {
        border-color: black;
        box-shadow: none;
    }



    .form-check {
        padding-left: 0;
    }

    .form-check-input {
        display: none;
    }

    .form-check-label {
        display: inline-block;
        padding: 8px 15px;
        margin-right: 10px;
        border: 1px solid black;
        font-size: 16px;
        border-radius: 4px;
        background-color: #fff;
        cursor: pointer;
        transition: background-color 0.3s, color 0.3s;
    }

    .form-check-input:checked+.form-check-label {
        background-color: #474bc2;
        color: white;
        border-color: #474bc2;
    }

    .custom-alert {
        background-color: #474bc2;
        color: white;
        border: 1px solid #373aa1;
    }

    .disabled-input {
        opacity: 0.5;
        pointer-events: none;
    }

    .active-button {
        cursor: pointer;
    }

    .btn:hover {
        background-color: #d1d1f0;
        color: black;
        border-color: black;
    }

    .btn-topic {
        margin: 0.5rem;
    }

    .btn-active {
        background-color: #d1d1f0;
        color: black;
    }


    .input-group-text {
        background-color: #474bc2;
        color: white;
    }

    .disabled-input,
    .input-group-text.disabled-input,
    .form-control.disabled-input {
        background-color: #e9ecef;
        color: #6c757d;
        cursor: not-allowed;
    }

    .disabled-input {
        background-color: #e9ecef;
        color: #6c757d;
        cursor: not-allowed;
        pointer-events: none;
    }






    /* ===== จอใหญ่: Badge ข้างปุ่ม, เส้นเชื่อมกลาง ===== */
    @media (min-width: 769px) {
        .status-step {
            flex: 1;
        }

        .status-badge {
            top: 20%;
            left: 85%;
            transform: translateY(-50%);
        }

        .status-step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 100%;
            width: 100%;
            height: 2px;
            background: #ccc;
            z-index: -1;
            transform: translateY(-50%);
        }
    }

    /* ===== จอเล็ก: Badge ใต้ปุ่ม ===== */
    @media (max-width: 768px) {
        .status-progress-container {
            flex-direction: column;
            margin: 20px;
        }

        .status-step {
            width: 100%;
        }

        .status-badge {
            position: relative;
            top: auto;
            left: auto;
            transform: none;
            margin-top: 5px;
        }

        .status-step::after {
            content: none;
        }
    }

    /* internship page */
</style>
@endsection

@section('content')

<!-- Navbar -->
@include('layouts.dashboard_before_approve.navbar')



<!-- Main Container -->
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('layouts.dashboard_before_approve.sidebar')

        <!-- Main Content -->
        <div class="col-md-8 content" style="margin-left: 20px;">
            <div class="container mt-5">
                @if(session('success'))
                <div class="alert alert-dismissible fade show custom-alert" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <p class="badge" style="font-weight:bold; background-color: #d1d1f0; color: black;">
                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                </p>
                <div class="header-content mb-0">
                    <h1 data-translate="ACCEPTANCE TERMS FORM">ACCEPTANCE TERMS FORM</h1>
                    <!-- ✅ แสดง icon ถ้า done -->
                    @if($task->status === 'done')
                    <i class="bi bi-check2-square text-success"></i>
                    @endif
                    <a href="{{ route('intern.view-auth_status', ['status' => 'acceptance_terms', 'id' => $task->application->application_id]) }}" style="border-radius:4px;" class="btn">
                        <i class="bi bi-arrow-left-short"></i><span data-translate="Back">Back</span>
                    </a>
                </div>
                <p class="duedate mt-0" data-translate="Due 2 days">Due 2 days</p>
                <p style="text-align:justify;" data-translate="This form outlines the essential terms and conditions for interns at Vanness Plus Consulting Co., Ltd. Interns must review, acknowledge, and agree to these terms, which cover work arrangements, confidentiality, compliance with company policies, and responsibility for assigned tasks during the internship.">This form outlines the essential terms and conditions for interns at Vanness Plus Consulting Co., Ltd. Interns must review, acknowledge, and agree to these terms, which cover work arrangements, confidentiality, compliance with company policies, and responsibility for assigned tasks during the internship.</p>
                <hr>

                <form action="{{ route('intern.acceptance_terms-auth.submit', ['application_task_id' => $task->id]) }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-bold" data-translate="EMAIL ADDRESS">EMAIL ADDRESS</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label for="university" class="form-label fw-bold" data-translate="UNIVERSITY">UNIVERSITY</label>
                            <input type="text" class="form-control" id="university" name="university" required>
                        </div>
                        <div class="col-md-6">
                            <label for="first_name" class="form-label fw-bold" data-translate="FIRST NAME">FIRST NAME</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="position" class="form-label fw-bold" data-translate="POSITION">POSITION</label>
                            <input type="text" class="form-control" id="position" name="position" required>
                        </div>
                        <div class="col-md-6">
                            <label for="last_name" class="form-label fw-bold" data-translate="LAST NAME">LAST NAME</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="internship_period" class="form-label fw-bold" data-translate="INTERNSHIP PERIOD">INTERNSHIP PERIOD</label>
                            <input type="text" class="form-control" id="internship_period" name="internship_period" required>
                        </div>
                    </div>

                    <p class="mt-3 mb-3" style="font-size:20px;" data-translate="At Vanness Plus Consulting Co., Ltd, we are committed to establishing clear and professional Acceptance Terms for our internship program. The following outlines the key terms and conditions that interns must acknowledge and agree to upon acceptance of their internship offer:">At Vanness Plus Consulting Co., Ltd, we are committed to establishing clear and professional Acceptance Terms for our internship program. The following outlines the key terms and conditions that interns must acknowledge and agree to upon acceptance of their internship offer:</p>

                    {{-- 1. Hybrid Option --}}
                    <div class="my-3">
                        <label style=" font-size:18px; font-weight: bold; text-transform:uppercase;" data-translate="For the hybrid internship option, working from the office or from home will be determined by the company:">For the hybrid internship option, working from the office or from home will be determined by the company:</label>
                        <div class="mb-3 mt-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="term_hybrid" id="hybridOptionAccepted" value="accepted" required>
                                <label class="form-check-label" for="hybridOptionAccepted" data-translate="Accepted">Accepted</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="term_hybrid" id="hybridOptionNotAccepted" value="not_accepted" required>
                                <label class="form-check-label" for="hybridOptionNotAccepted" data-translate="Not Accepted">Not Accepted</label>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Confidential --}}
                    <div class="my-3">
                        <label style=" font-size:18px; font-weight: bold; text-transform:uppercase;" data-translate="Any information or work conducted during the internship is considered internal and must not be shared with others without permission:">Any information or work conducted during the internship is considered internal and must not be shared with others without permission:</label>
                        <div class="mb-3 mt-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="term_confidential" id="infoSharingAccepted" value="accepted" required>
                                <label class="form-check-label" for="infoSharingAccepted">Accepted</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="term_confidential" id="infoSharingNotAccepted" value="not_accepted" required>
                                <label class="form-check-label" for="infoSharingNotAccepted">Not Accepted</label>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Rules --}}
                    <div class="my-3">
                        <label style=" font-size:18px; font-weight: bold; text-transform:uppercase;" data-translate="Interns are required to follow the company's rules and regulations. In case of violation, the company reserves the right to send the intern back to the university:">Interns are required to follow the company's rules and regulations. In case of violation, the company reserves the right to send the intern back to the university:</label>
                        <div class="mb-3 mt-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="term_rules" id="rulesComplianceAccepted" value="accepted" required>
                                <label class="form-check-label" for="rulesComplianceAccepted">Accepted</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="term_rules" id="rulesComplianceNotAccepted" value="not_accepted" required>
                                <label class="form-check-label" for="rulesComplianceNotAccepted">Not Accepted</label>
                            </div>
                        </div>
                    </div>

                    {{-- 4. Self Learning --}}
                    <div class="my-3">
                        <label style=" font-size:18px; font-weight: bold; text-transform:uppercase;" data-translate="THE COMPANY EMPHASIZES SELF-LEARNING AND PERSONAL DEVELOPMENT OVER FORMAL CLASSROOM TRAINING. INTERNS ARE RESPONSIBLE FOR THEIR ASSIGNED TASKS AND MAY NOT EXTEND DEADLINES WITHOUT APPROVAL FROM THEIR SUPERVISOR">THE COMPANY EMPHASIZES SELF-LEARNING AND PERSONAL DEVELOPMENT OVER FORMAL CLASSROOM TRAINING. INTERNS ARE RESPONSIBLE FOR THEIR ASSIGNED TASKS AND MAY NOT EXTEND DEADLINES WITHOUT APPROVAL FROM THEIR SUPERVISOR</label>
                        <div class="mb-3 mt-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="term_self_learning" id="selfLearningAccepted" value="accepted" required>
                                <label class="form-check-label" for="selfLearningAccepted">Accepted</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="term_self_learning" id="selfLearningNotAccepted" value="not_accepted" required>
                                <label class="form-check-label" for="selfLearningNotAccepted">Not Accepted</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                        class="btn mb-3"
                        style="background-color:#474bc2; color:white; font-size:18px; border-radius:4px;"
                        data-translate="Send"
                        {{ $task->status === 'done' ? 'disabled' : '' }}>
                        Send
                    </button>
                </form>

            </div>
        </div>

    </div>

</div>
@endsection

@section('script')
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        const inputGroup = document.querySelector('.input-group');
        const fileInput = document.getElementById('fileInput');
        const fileNameDisplay = document.querySelector('.input-group input[type="text"]');
        const inputGroupText = document.querySelector('.input-group-text');

        if (inputGroup && fileInput && fileNameDisplay) {
            inputGroup.addEventListener('click', function() {
                if (!fileInput.disabled) {
                    fileInput.click();
                }
            });

            fileInput.addEventListener('change', function() {
                fileNameDisplay.value = this.files.length > 0 ? this.files[0].name : "Select the file to upload";
            });
        }

        // ป้องกัน error ถ้า element ไม่มี
        if (inputGroupText) {
            inputGroupText.onclick = function() {
                if (!fileInput.disabled) {
                    fileInput.click();
                }
            };
        }
    });
</script>
@endsection