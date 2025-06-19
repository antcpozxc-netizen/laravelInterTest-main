@extends('layouts.intern.internLayout')
@section('styles')
<style type="text/css" rel="stylesheet">
    body {
        background-color: #ffffff;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .badge {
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
</style>
@endsection

@section('content')
<!-- Navigation Bar -->
@extends('layouts.intern.navbar')

@section('content')
<div class="container mt-5">
    <p class="badge" style="font-weight:bold; background-color: #d1d1f0; color: black;">
        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
    </p>

    <div class="header-content mb-0">
        <h1 data-translate="SKILL TEST">SKILL TEST</h1>
        @if($task->status === 'done')
        <i class="bi bi-check2-square text-success"></i>
        @endif
        <!-- <a href="#" style=" border-radius:4px;" class="btn " onclick="history.back()">
            <i class="bi bi-arrow-left-short"></i><span data-translate="Back">Back</span>
        </a> -->
        <a href="{{ route('intern.view_status', ['status' => 'request_application', 'id' => $task->application->application_id]) }}" style="border-radius:4px;" class="btn">
            <i class="bi bi-arrow-left-short"></i><span data-translate="Back">Back</span>
        </a>

    </div>
    <p class="duedate mt-0" data-translate="Due today">Due today</p>
    <h2 data-translate="Greeting from Vanness Plus Consulting Co., Ltd.">Greeting from Vanness Plus Consulting Co., Ltd.</h2>
    <p data-translate="Please do the skill test by choosing at least one of the following topics:">Please do the skill test by choosing at least one of the following topics:</p>
    <ol>
        <li data-translate="Design the dashboard of applicants tracking in the sense of applying, rejected, accepted, interviewed.">
            Design the dashboard of applicants tracking in the sense of applying, rejected, accepted, interviewed.
        </li>
        <li data-translate="Designing the dashboard of web or mobile application to show the status of applicants who applied the Internship Program with company.">
            Designing the dashboard of web or mobile application to show the status of applicants who applied the Internship Program with company.
        </li>
        <li data-translate="Designing the dashboard of web or mobile application to submit the assignments in each subject to professor.">
            Designing the dashboard of web or mobile application to submit the assignments in each subject to professor.
        </li>
    </ol>
    <p data-translate="In case of any further queries, please kindly feel free to contact us anytime.">
        In case of any further queries, please kindly feel free to contact us anytime.
    </p>
    <hr>

    <!-- ฟอร์มส่งคำตอบ -->
    <form action="{{ route('intern.skill_test.submit', ['application_task_id' => $task->id]) }}" method="POST" enctype="multipart/form-data">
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