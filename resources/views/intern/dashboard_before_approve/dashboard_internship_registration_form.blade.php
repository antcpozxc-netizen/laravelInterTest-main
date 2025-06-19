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

    /* .badge {
        display: inline-block;
        padding: 10px 12px;
        font-size: 0.75em;
        font-weight: 3;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 0.375rem;
        background-color: #d1d1f0;
        color: black;
    } */

    .btn {
        background-color: #d1d1f0;
        color: black;
        border-radius: 0px;
        border: none;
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

    .btn-custom {
        background-color: #d1d1f0;
        color: black;
        border: none;
        border-radius: 0.375rem;
        padding: 10px 20px;
    }

    .btn-custom.active {
        background-color: #474bc2;
        color: white;
    }

    .input-group-text {
        background-color: #474bc2;
        color: white;
    }

    .form-control[readonly] {
        background-color: transparent;
        cursor: pointer;
    }

    .toggle-select {
        display: inline-block;
        padding: 5px 10px;
        cursor: pointer;
        border: 1px solid #ccc;
        margin-right: 5px;

    }

    .toggle-select.active {
        background-color: #474bc2;
        color: white;
        border-color: #474bc2;
    }

    #internshipTypeSelectors {
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
        gap: 10px;
    }

    input[type="text"].toggle-input {
        width: auto;
        flex-grow: 1;
    }

    .custom-alert {
        background-color: #474bc2;
        color: white;
        border: 1px solid #373aa1;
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
                @if (session('success'))
                <div class="alert alert-dismissible fade show custom-alert" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                <p class="badge" style="font-weight:bold; background-color: #d1d1f0; color: black;">
                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                </p>
                <div class="header-content mb-0">
                    <h1 data-translate="INTERNSHIP REGISTRATION FORM">INTERNSHIP REGISTRATION FORM</h1>
                    @if($task->status === 'done')
                    <i class="bi bi-check2-square text-success"></i>
                    @endif
                    <a href="{{ route('intern.view-auth_status', ['status' => 'request_application', 'id' => $task->application->application_id]) }}" style="border-radius:4px;" class="btn">
                        <i class="bi bi-arrow-left-short"></i><span data-translate="Back">Back</span>
                    </a>
                </div>
                <p class="duedate mt-0" data-translate="Due today">Due today</p>
                <p data-translate="Agreement, consent for the company to collect information for job applications according to the ActR.AB.B Personal information protection This form aims to store first name, last name, telephone number, address, email, national ID card number, photograph, work history, age, race, health, disability, labor union, genetics, biological, health information (for example. For example. such as a medical certificate) or any other information that affects the owner of personal data. for job recruitment The applicant has consented to the company. Store such information Therefore, we have filled in the information below. If you do not consent to the storage of information You can cancel filling in this information">Agreement, consent for the company to collect information for job applications according to the ActR.AB.B Personal information protection This form aims to store first name, last name, telephone number, address, email, national ID card number, photograph, work history, age, race, health, disability, labor union, genetics, biological, health information (for example. For example. such as a medical certificate) or any other information that affects the owner of personal data. for job recruitment The applicant has consented to the company. Store such information Therefore, we have filled in the information below. If you do not consent to the storage of information You can cancel filling in this information</p>
                <form method="POST" action="{{ route('intern.internship_registration.submit', ['task_id' => $task->id]) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label" data-translate="NAME">NAME</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label" data-translate="EMAIL ADDRESS">EMAIL ADDRESS</label>
                                <input type="email" class="form-control" style="border:2px solid black; border-radius:4px;" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label" data-translate="PHONE NUMBER">PHONE NUMBER</label>
                                <input type="tel" class="form-control" style="border:2px solid black; border-radius:4px;" id="phone" name="phone" required>
                            </div>
                            <div class="mb-3">
                                <label for="nickname" class="form-label" data-translate="NICKNAME">NICKNAME</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="nickname" name="nickname">
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label" data-translate="ADDRESS">ADDRESS</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="address" name="address">
                            </div>
                            <div class="mb-3">
                                <label for="dateOfBirth" class="form-label" data-translate="DATE OF BIRTH">DATE OF BIRTH</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                                    <input type="text" id="dateOfBirth" name="date_of_birth" class="form-control" style="border:2px solid black;border-left:none; border-radius:0 4px 4px 0;" placeholder="MM/DD/YYYY">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" data-translate="BLOOD TYPE">BLOOD TYPE</label>
                                <div id="bloodTypeSelector" class="mb-3">
                                    <div class="toggle-select" style="border:2px solid black; border-radius:4px;" onclick="selectBloodType('A');">A</div>
                                    <div class="toggle-select" style="border:2px solid black; border-radius:4px;" onclick="selectBloodType('B');">B</div>
                                    <div class="toggle-select" style="border:2px solid black; border-radius:4px;" onclick="selectBloodType('AB');">AB</div>
                                    <div class="toggle-select" style="border:2px solid black; border-radius:4px;" onclick="selectBloodType('O');">O</div>
                                    <input type="text" id="bloodTypeOther" class="form-control" placeholder="Other" style="display:inline-block; width:auto; border:2px solid black; border-radius:4px;">
                                </div>
                                <input type="hidden" id="blood_type" name="blood_type">
                            </div>
                            <div class="mb-3">
                                <label for="lineId" class="form-label" data-translate="LINE ID">LINE ID</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="lineId" name="line_id">
                            </div>
                            <div class="mb-3">
                                <label for="strength" class="form-label" data-translate="YOUR STRENGTH">YOUR STRENGTH</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="strength" name="strength">
                            </div>
                            <div class="mb-3">
                                <label for="weakness" class="form-label" data-translate="YOUR WEAKNESS">YOUR WEAKNESS</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="weakness" name="weakness">
                            </div>
                            <div class="mb-3">
                                <label for="opportunity" class="form-label" data-translate="YOUR OPPORTUNITY">YOUR OPPORTUNITY</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="opportunity" name="opportunity">
                            </div>
                            <div class="mb-3">
                                <label for="threats" class="form-label" data-translate="YOUR THREATS">YOUR THREATS</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="threats" name="threat">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="university" class="form-label" data-translate="UNIVERSITY">UNIVERSITY</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="university" name="university">
                            </div>
                            <div class="mb-3">
                                <label for="qualification" class="form-label" data-translate="QUALIFICATION">QUALIFICATION</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="qualification" name="qualification">
                            </div>
                            <div class="mb-3">
                                <label for="fieldOfStudy" class="form-label" data-translate="FIELD OF STUDY / MAJOR">FIELD OF STUDY / MAJOR</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="fieldOfStudy" name="major">
                            </div>
                            <div class="mb-3">
                                <label for="gpa" class="form-label" data-translate="GPA.">GPA.</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="gpa" name="gpa">
                            </div>
                            <div class="mb-3">
                                <label for="resume" class="form-label" data-translate="RESUME">RESUME</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-file-earmark"></i></span>
                                    <input type="text" class="form-control file-name" style="border:2px solid black;border-left:none; border-radius:0 4px 4px 0;" placeholder="Select the file to upload" readonly>
                                    <input type="file" id="fileInput" class="form-control file-input d-none" aria-label="Upload file" name="resume_file" accept=".pdf">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="position" class="form-label" data-translate="POSITION">POSITION</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="position" name="position" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" data-translate="HAVE YOUR OWN PC OR NOTEBOOK?">HAVE YOUR OWN PC OR NOTEBOOK?</label>
                                <div id="pcOwnership" class="mb-3">
                                    <div class="toggle-select" style="border:2px solid black; border-radius:4px;" onclick="selectPC('Yes');">Yes</div>
                                    <div class="toggle-select" style="border:2px solid black; border-radius:4px;" onclick="selectPC('No');">No</div>
                                </div>
                                <input type="hidden" id="pc_own" name="pc_own">
                            </div>
                            <div class="mb-3">
                                <label for="internshipPeriod" class="form-label" data-translate="INTERNSHIP PERIOD">INTERNSHIP PERIOD</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="internshipPeriod" name="internship_period" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" data-translate="REASON">REASON</label>
                                <div id="reasonSelectors">
                                    <div class="toggle-select" style="border:2px solid black; border-radius:4px;" onclick="selectReason('University Compulsory');">University Compulsory</div>
                                    <div class="toggle-select" style="border:2px solid black; border-radius:4px;" onclick="selectReason('Voluntary');">Voluntary</div>
                                    <div class="toggle-select" style="border:2px solid black; border-radius:4px;" onclick="selectReason('Other');">Other</div>
                                </div>
                                <input type="hidden" id="reason" name="reason">
                            </div>
                            <div class="mb-3">
                                <label for="sourceOfRecruitment" class="form-label" data-translate="Source of Recruitment Announcement">Source of Recruitment Announcement</label>
                                <input type="text" class="form-control" style="border:2px solid black; border-radius:4px;" id="sourceOfRecruitment" name="source">
                            </div>
                            <div class="container mt-5">
                                <div class="mb-3">
                                    <label class="form-label" data-translate="INTERNSHIP TYPE">INTERNSHIP TYPE</label>
                                    <div id="internshipTypeSelectors">
                                        <div class="toggle-select" style="border:2px solid black; border-radius:4px;" onclick="selectInternshipType('WFH 100%');">WFH 100%</div>
                                        <div class="toggle-select" style="border:2px solid black; border-radius:4px;" onclick="selectInternshipType('WFO 100%');">WFO 100%</div>
                                        <div class="toggle-select" style="border:2px solid black; border-radius:4px;" onclick="selectInternshipType('Hybrid');">Hybrid</div>
                                        <input type="text" class="form-control toggle-input" style="border:2px solid black; border-radius:4px;" id="otherInternshipType" placeholder="Other" onfocus="selectInternshipType(this.value);" oninput="selectInternshipType(this.value);">
                                    </div>
                                    <input type="hidden" id="internship_type" name="internship_type">
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="submit"
                        class="btn mb-3"
                        style="background-color:#474bc2;color:white; border-radius:4px;"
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
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        // === File input name display ===
        document.querySelectorAll(".file-input").forEach((fileInput) => {
            const textInput = fileInput.closest(".input-group").querySelector(".file-name");

            fileInput.addEventListener("change", function() {
                textInput.value = this.files.length > 0 ? this.files[0].name : "Select the file to upload";
            });

            textInput.parentElement.addEventListener("click", function() {
                fileInput.click();
            });
        });

        document.querySelectorAll(".input-group-text").forEach((label) => {
            label.addEventListener("click", function() {
                const fileInput = this.closest(".input-group").querySelector(".file-input");
                fileInput.click();
            });
        });

        // === Use flatpickr for date of birth ===
        const dobInput = document.getElementById('dateOfBirth');
        if (dobInput) {
            flatpickr(dobInput, {
                enableTime: false,
                dateFormat: "m/d/Y",
                locale: {
                    firstDayOfWeek: 1
                },
                onChange: function(selectedDates, dateStr, instance) {
                    instance.input.value = dateStr;
                },
            });
        } else {
            console.warn('#dateOfBirth not found in DOM');
        }
    });

    // === Blood type toggle logic ===
    window.selectBloodType = function(type) {
        const selectors = document.querySelectorAll('#bloodTypeSelector .toggle-select');
        selectors.forEach(el => {
            if (el.textContent.trim() === type) {
                el.classList.add('active');
            } else {
                el.classList.remove('active');
            }
        });

        document.getElementById('blood_type').value = type;

        if (type !== 'Other') {
            document.getElementById('bloodTypeOther').value = '';
        }
    }

    // === PC own toggle logic ===
    window.selectPC = function(choice) {
        const selectors = document.querySelectorAll('#pcOwnership .toggle-select');
        selectors.forEach(el => {
            el.classList.remove('active');
            if (el.textContent.trim() === choice) {
                el.classList.add('active');
            }
        });

        document.getElementById('pc_own').value = (choice === 'Yes') ? 1 : 0;
    }

    // === Reason toggle logic ===
    window.selectReason = function(selectedReason) {
        const reasonSelectors = document.querySelectorAll('#reasonSelectors .toggle-select');
        reasonSelectors.forEach(selector => {
            selector.classList.remove('active');
            if (selector.textContent.trim() === selectedReason) {
                selector.classList.add('active');
            }
        });

        document.getElementById('reason').value = selectedReason;
    }

    // === Internship type toggle logic ===
    window.selectInternshipType = function(type) {
        const selectors = document.querySelectorAll('#internshipTypeSelectors .toggle-select');
        selectors.forEach(el => el.classList.remove('active'));

        if (type === 'WFH 100%' || type === 'WFO 100%' || type === 'Hybrid') {
            selectors.forEach(el => {
                if (el.textContent.trim() === type) {
                    el.classList.add('active');
                }
            });
            document.getElementById('otherInternshipType').value = '';
        } else {
            document.getElementById('otherInternshipType').value = type;
            document.getElementById('otherInternshipType').classList.add('active');
        }

        document.getElementById('internship_type').value = type;
    }
</script>
@endsection