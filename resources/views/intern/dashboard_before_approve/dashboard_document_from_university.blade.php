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
                <!-- ✅ แสดงสถานะจริง -->
                <p class="badge" style="font-weight:bold; background-color: #d1d1f0; color: black;">
                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                </p>
                <div class="header-content mb-0">
                    <h1 data-translate="DOCUMENT FROM UNIVERSITY">DOCUMENT FROM UNIVERSITY</h1>
                    <!-- ✅ แสดง icon ถ้า done -->
                    @if($task->status === 'done')
                    <i class="bi bi-check2-square text-success"></i>
                    @endif
                    <a href="{{ route('intern.view-auth_status', ['status' => 'request_document', 'id' => $task->application->application_id]) }}" style="border-radius:4px;" class="btn">
                        <i class="bi bi-arrow-left-short"></i><span data-translate="Back">Back</span>
                    </a>
                </div>
                <p class="duedate" data-translate="Due 2 weeks">Due 2 weeks</p>
                <p class="mb-3"><span data-translate="Dear">Dear</span> {{ $application->intern->first_name }} {{ $application->intern->last_name }}</p>
                <p class="indent-text" data-translate="From what you have applied to join the internship program for the position {{ $application->program->title }}, with a training period between {{ \Carbon\Carbon::parse($application->start_date)->translatedFormat('j F Y') }} and {{ \Carbon\Carbon::parse($application->end_date)->translatedFormat('j F Y') }}, the company is pleased to accept you to join the internship with the company. Therefore, we request that documents requesting internship assistance from the university be submitted within 2 weeks after the results are reported.">From what you have applied to join the internship program for the position UX/UI Designer Trainee, with a training period between 25 November 2024 and 14 March 2025, the company is pleased to accept you to join the internship with the company. Therefore, we request that documents requesting internship assistance from the university be submitted within 2 weeks after the results are reported.</p>
                <p data-translate="If you are stuck in any way, Please notify me back. Otherwise, it will be considered a waiver.">If you are stuck in any way, Please notify me back. Otherwise, it will be considered a waiver.</p>
                <hr>

                <!-- ✅ ฟอร์มส่งไฟล์ -->
                <form action="{{ route('intern.documents_university-auth.submit', ['application_task_id' => $task->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <h3 data-translate="YOUR DOCUMENT">YOUR DOCUMENT</h3>

                    <div class="input-group mb-1">
                        <label class="input-group-text {{ $task->status === 'done' ? 'disabled' : '' }}" for="fileInput" style="background-color: #474bc2;">
                            <i class="bi bi-file-earmark" style="color:white;"></i>
                        </label>
                        <input type="text"
                            id="fileNameDisplay"
                            class="form-control"
                            style="border:1px solid gray;border-left:none; border-radius:0 4px 4px 0;"
                            placeholder="Select the file to upload"
                            readonly
                            {{ $task->status === 'done' ? 'disabled' : '' }}>
                        <input type="file"
                            name="document_file"
                            id="fileInput"
                            class="form-control d-none"
                            accept=".pdf"
                            aria-label="Upload file"
                            {{ $task->status === 'done' ? 'disabled' : '' }}>
                    </div>
                    <p class="mt-0 text-muted" style="font-size:12px;">*Supports size up to 10 MB</p>

                    <button type="submit"
                        class="btn mb-3"
                        style="background-color:#474bc2;color:white; border-radius: 4px;"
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
        const fileInput = document.getElementById('fileInput');
        const fileNameDisplay = document.getElementById('fileNameDisplay');

        if (!fileInput.disabled) {
            document.querySelector('.input-group').addEventListener('click', function() {
                fileInput.click();
            });

            fileInput.addEventListener('change', function() {
                fileNameDisplay.value = this.files.length > 0 ? this.files[0].name : "Select the file to upload";
            });
        }
    });
</script>
@endsection