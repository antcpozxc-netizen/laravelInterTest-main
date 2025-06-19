@extends('layouts.intern.internLayout')

@section('styles')

<style rel="stylesheet" type="text/css">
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

    .topic {
        margin: 10px 0;
    }

    .duedate {
        font-size: 12px;
    }

    .input-group-text {
        background-color: #474bc2;
    }

    .indent-text {
        text-indent: 2rem;
        text-align: justify;
        display: block;
    }
</style>

@endsection

@section('content')
@include('layouts.intern.navbar')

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
        <a href="{{ route('intern.view_status', ['status' => 'request_document', 'id' => $task->application->application_id]) }}" style="border-radius:4px;" class="btn">
            <i class="bi bi-arrow-left-short"></i><span data-translate="Back">Back</span>
        </a>
    </div>
    <p class="duedate" data-translate="Due 2 weeks">Due 2 weeks</p>
    <p class="mb-3"><span data-translate="Dear">Dear</span> {{ $application->intern->first_name }} {{ $application->intern->last_name }}</p>
    <p class="indent-text" data-translate="From what you have applied to join the internship program for the position {{ $application->program->title }}, with a training period between {{ \Carbon\Carbon::parse($application->start_date)->translatedFormat('j F Y') }} and {{ \Carbon\Carbon::parse($application->end_date)->translatedFormat('j F Y') }}, the company is pleased to accept you to join the internship with the company. Therefore, we request that documents requesting internship assistance from the university be submitted within 2 weeks after the results are reported.">From what you have applied to join the internship program for the position UX/UI Designer Trainee, with a training period between 25 November 2024 and 14 March 2025, the company is pleased to accept you to join the internship with the company. Therefore, we request that documents requesting internship assistance from the university be submitted within 2 weeks after the results are reported.</p>
    <p data-translate="If you are stuck in any way, Please notify me back. Otherwise, it will be considered a waiver.">If you are stuck in any way, Please notify me back. Otherwise, it will be considered a waiver.</p>
    <hr>

    <!-- ✅ ฟอร์มส่งไฟล์ -->
    <form action="{{ route('intern.documents_university.submit', ['application_task_id' => $task->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h3 data-translate="YOUR DOCUMENT">YOUR DOCUMENT</h3>

        <div class="input-group mb-1">
            <label class="input-group-text {{ $task->status === 'done' ? 'disabled' : '' }}" for="fileInput" style="background-color: #474bc2;">
                <i class="bi bi-file-earmark" style="color:white;"></i>
            </label>
            <input type="text"
                id="fileNameDisplay"
                class="form-control"
                style="border:2px solid black;border-left:none; border-radius:0 4px 4px 0;"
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