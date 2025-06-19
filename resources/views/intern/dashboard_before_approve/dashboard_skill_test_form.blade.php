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
                <p class="badge" style="font-weight:bold; background-color: #d1d1f0; color: black;">
                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                </p>

                <div class="header-content mb-0">
                    <h1 data-translate="SKILL TEST">SKILL TEST</h1>
                    @if($task->status === 'done')
                    <i class="bi bi-check2-square text-success"></i>
                    @endif
                    <a href="{{ route('intern.view-auth_status', ['status' => 'request_application', 'id' => $task->application->application_id]) }}" style="border-radius:4px;" class="btn">
                        <i class="bi bi-arrow-left-short"></i><span data-translate="Back">Back</span>
                    </a>

                </div>
                <p class="duedate mt-0" data-translate="Due today">Due today</p>
                <!-- @php
                $dueDate = \Carbon\Carbon::parse($application->status_due_date);
                $daysRemaining = \Carbon\Carbon::now()->diffInDays($dueDate, false);
                @endphp
                <div class="duedate mt-0 mb-3">
                    {{ $daysRemaining >= 0 ? 'in ' . $daysRemaining . ' days' : abs($daysRemaining) . ' days ago' }}
                </div> -->
                <!-- <br> -->
                @if ($skillTest)
                <div class="skill-test-description">
                    {!! nl2br(e($skillTest->description)) !!}
                </div>
                @else
                <p data-translate="No skill test available for this program.">No skill test available for this program.</p>
                @endif
                <hr>

                <!-- ฟอร์มส่งคำตอบ -->
                <form action="{{ route('intern.skill_test-auth.submit', ['application_task_id' => $task->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Select Topics -->
                    <h3 data-translate="Select Topics">Select Topics</h3>
                    <p class="m-0" style="font-size:12px;">* Select one topic</p>
                    <input type="hidden" name="selected_topic" id="selectedTopic">

                    <div>
                        @foreach ([1, 2, 3] as $topic)
                        @php
                        $isSubmitted = in_array((string)$topic, $submittedTopics ?? []);
                        @endphp
                        <button type="button"
                            class="btn select_button btn-secondary btn-topic"
                            data-topic="{{ $topic }}"
                            style="
                border: {{ $isSubmitted ? 'none' : '1px solid black' }};
                border-radius:4px;
                {{ $isSubmitted ? 'background-color:#474bc2; color:white; cursor:not-allowed;' : '' }}
            "
                            {{ $isSubmitted ? 'disabled' : '' }}>
                            {{ $topic }}
                        </button>
                        @endforeach
                    </div>

                    <!-- Select Answer Type -->
                    <h3 data-translate="Select Answer Type">Select Answer Type</h3>
                    <input type="hidden" name="answer_type" id="answerType">
                    <div class="mb-3">
                        <button type="button" class="btn select_button btn-info answer-type me-4" data-type="file">PDF File</button>
                        <button type="button" class="btn select_button btn-info answer-type me-4" data-type="file">ZIP File</button>
                        <button type="button" class="btn select_button btn-info answer-type me-4" data-type="link">Link</button>
                    </div>

                    <!-- Your Answer -->
                    <h3 data-translate="Your Answer">Your Answer</h3>

                    <!-- File Upload Input -->
                    <div class="input-group mb-1">
                        <label class="input-group-text" for="fileInput">
                            <i class="bi bi-file-earmark"></i>
                        </label>
                        <input type="text" class="form-control" id="fileNameDisplay" placeholder="Select the file to upload" readonly>
                        <input type="file" name="answer_file" id="fileInput" class="form-control d-none">
                    </div>
                    <p class="mt-0 text-muted" style="font-size:12px;">*Supports size up to 10 MB</p>

                    <!-- Link Input -->
                    <div class="input-group mb-3">
                        <span class="input-group-text">
                            <i class="bi bi-link-45deg"></i>
                        </span>
                        <input type="text" id="linkInput" name="answer_link" class="form-control" placeholder="Enter the link here...">
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn mb-3" style="background-color:#474bc2;color:white; border-radius:4px;" data-translate="Send">Send</button>
                </form>
            </div>
        </div>

    </div>

</div>
@endsection

@section('script')
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        // เริ่มต้น: ปิดทั้ง File และ Link input
        const fileInput = document.getElementById('fileInput');
        const fileTextInput = document.getElementById('fileNameDisplay');
        const linkInput = document.getElementById('linkInput');

        fileInput.disabled = true;
        fileTextInput.disabled = true;
        linkInput.disabled = true;

        // Handle Topic Selection (เลือกได้แค่ 1)
        document.querySelectorAll('.btn-topic').forEach(button => {
            button.addEventListener('click', function() {
                if (this.disabled) return;

                document.querySelectorAll('.btn-topic').forEach(btn => btn.classList.remove('btn-active'));
                this.classList.add('btn-active');
                document.getElementById('selectedTopic').value = this.getAttribute('data-topic');
            });
        });

        // Handle Answer Type Selection (เลือกได้แค่ 1)
        document.querySelectorAll('.answer-type').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelectorAll('.answer-type').forEach(btn => btn.classList.remove('btn-active'));
                this.classList.add('btn-active');

                const type = this.getAttribute('data-type');
                document.getElementById('answerType').value = type;

                toggleInput(type); // เปิด input ที่ตรงกับ type
            });
        });

        // Toggle File/Link Inputs
        function toggleInput(type) {
            if (type === 'file') {
                const activeButton = document.querySelector('.answer-type.btn-active');
                const fileType = activeButton ? activeButton.innerText.trim().toLowerCase() : '';

                // ปรับ accept ตามประเภทไฟล์
                if (fileType === 'pdf file') {
                    fileInput.setAttribute('accept', '.pdf');
                } else if (fileType === 'zip file') {
                    fileInput.setAttribute('accept', '.zip,.rar,.7z'); // เพิ่ม .rar, .7z ถ้ารองรับ
                } else {
                    fileInput.removeAttribute('accept');
                }

                fileInput.disabled = false;
                fileTextInput.disabled = false;

                linkInput.disabled = true;
                linkInput.value = '';
            } else if (type === 'link') {
                linkInput.disabled = false;

                fileInput.disabled = true;
                fileInput.value = '';
                fileInput.removeAttribute('accept'); // ล้าง accept
                fileTextInput.value = '';
                fileTextInput.disabled = true;
            }
        }

        // Click File Input
        document.querySelector('.input-group').addEventListener('click', function() {
            if (!fileInput.disabled) {
                fileInput.click();
            }
        });

        // Show File Name After Selecting
        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                fileTextInput.value = this.files[0].name;
            } else {
                fileTextInput.value = "Select the file to upload";
            }
        });
    });
</script>
@endsection