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

    .custom-alert {
        background-color: #474bc2;
        color: white;
        border: 1px solid #373aa1;
    }
</style>
@endsection

@section('content')
<!-- Navigation Bar -->
@include('layouts.intern.navbar')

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
        <h1 data-translate="INTRODUCE YOURSELF VIDEO">INTRODUCE YOURSELF VIDEO</h1>
        @if($task->status === 'done')
        <i class="bi bi-check2-square text-success"></i>
        @endif
        <a href="{{ route('intern.view_status', ['status' => 'request_application', 'id' => $task->application->application_id]) }}" style="border-radius:4px;" class="btn">
            <i class="bi bi-arrow-left-short"></i><span data-translate="Back">Back</span>
        </a>
    </div>
    <form action="{{ route('intern.update_status.video') }}" method="POST" style="display: inline-flex; align-items: center;">
        @csrf
        <input type="hidden" name="task_id" value="{{ $task->id }}">
        <select name="status" onchange="this.form.submit()" class="form-select" style="width: auto;" {{ $task->status === 'done' ? 'disabled' : '' }}>
            <option disabled {{ !$task->status ? 'selected' : '' }}>Change Status</option>
            <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>Done</option>
        </select>
    </form>
    <p class="duedate mt-0" data-translate="Due today">Due today</p>
    <p data-translate="Greeting from Vanness Plus Consulting Co., Ltd.">Greeting from Vanness Plus Consulting Co., Ltd.</p>
    <p data-translate="The questions :">The questions :</p>
    <ol>
        <li data-translate="Please give the reason that you are interested in the role of Trainee">Please give the reason that you are interested in the role of Trainee</li>
        <li data-translate="Is this a mandatory course in your university?"> Is this a mandatory course in your university?</li>
        <li data-translate="Tell about your mindsets to do the work both individually and team work">Tell about your mindsets to do the work both individually and team work</li>
        <li data-translate="What is your internship period?">What is your internship period?</li>
        <li data-translate="Do you prefer to work from the office? if not, do you prefer to work from home 100%?">Do you prefer to work from the office? if not, do you prefer to work from home 100%?</li>
    </ol>
    <p data-translate="In case of any further queries, please kindly feel free to contact us anytime.">In case of any further queries, please kindly feel free to contact us anytime.</p>
    <hr>
    <h3 data-translate="YOUR VIDEO">YOUR VIDEO</h3>
    <!-- ฟอร์ม -->
    <form action="{{ route('intern.introduce_video.submit', ['task_id' => $task->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="input-group mb-1">
            <label class="input-group-text" for="fileInput">
                <i class="bi bi-file-earmark" style="color:#fff;"></i>
            </label>
            <input type="text"
                class="form-control"
                style="border:2px solid black;border-left:none; border-radius:0 4px 4px 0;"
                placeholder="Select the file to upload"
                readonly
                {{ $task->status === 'done' ? 'disabled' : '' }}>

            <input type="file"
                id="fileInput"
                name="video_file"
                class="form-control d-none"
                accept="video/mp4"
                aria-label="Upload file"
                {{ $task->status === 'done' ? 'disabled' : '' }}>

        </div>
        <p class="mt-0 text-muted" style="font-size:12px;">*Supports size up to 100 MB</p>

        <button type="submit"
            class="btn mb-3"
            style="background-color:#474bc2;color:white; border-radius:4px;"
            data-translate="Send"
            {{ $task->status === 'done' ? 'disabled' : '' }}>
            Send
        </button>
    </form>


</div>

@endsection


@section('script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log(document.getElementById('fileInput').files[0]);
        const fileInput = document.getElementById('fileInput');
        const fileNameDisplay = document.querySelector('.input-group input[type="text"]');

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