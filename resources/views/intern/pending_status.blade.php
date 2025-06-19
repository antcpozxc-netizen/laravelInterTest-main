@extends('layouts.intern.internLayout')
@section('styles')
<style type="text/css">
    body {
        background-color: #ffffff;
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
        left: 0;
        transform: translate(10%, -50%);

    }

    .inner-circle {
        background-color: #474bc2;
        border-radius: 50%;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #000000;
        font-size: 38px;
        font-family: Arial, sans-serif;


    }


    .inner-circle span {
        padding: 20px;
    }

    .buttons {
        width: 100%;
        background: #f8f9fa;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        border-radius: 10px;
        padding: 20px;

        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        gap: 30px;
        margin-top: 20px;

    }

    .button {
        background: #ffffff;
        color: #000000;
        border: 1px solid #000000;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;


    }

    /* .badge-container {
        display: flex;
        align-items: center;
        position: relative;
    }

    .badge {
        background-color: #007bff;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        position: relative;
        z-index: 2;
    } */

    /* .line {
            height: 2px;
            width:20px;
            background-color: red;
            color:red;
            flex-grow: 1;
            position:relative;
        }

        .line.before {
            margin-right: 5px;
        }

        .line.after {
            margin-left: 5px;
        } */

    .status-button-color {
        background: #474bc2;
    }

    .button:hover {
        background: #474bc2;
    }

    .status-card {
        width: 100%;
        padding: 20px;
        background-color: #ffffff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);

        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }

    .status-description {
        align-self: center;
        width: 400px;
        text-align: center;


    }

    .status-description img {
        width: 300px;
        height: 200px;
    }

    /* ////////////////////////////////////// */

    .status-progress-container {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin: 30px 200px;
        padding: 20px;
        background: #f8f8f8;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        flex-wrap: nowrap;
    }

    .status-step {
        position: relative;
        text-align: center;
        flex: 1;
        margin: 10px;
        /*  */
    }

    .status-btn {
        width: 40px;
        height: 40px;
        border: 1px solid black;
        border-radius: 6px;
        font-weight: bold;
        background: #fff;
        color: #000;
        margin: auto;
        /* ✅ ตรงกลางแนวตั้ง */
        display: block;
        /* ✅ ปุ่มตรงกลางแนวนอน */
    }

    .status-btn.current {
        background-color: #4b4bc2;
        color: #fff;
        border: none;
    }

    .status-btn.completed {
        background-color: #b1bbe7;
        color: #fff;
        border: none;
    }

    .status-label {
        margin-top: 8px;
        font-size: 14px;
        font-weight: 500;
        white-space: normal;
        /* ✅ อนุญาตให้ข้อความใต้ปุ่มขึ้นบรรทัดใหม่ */
        line-height: 1.2;
        /* ✅ ปรับให้อ่านง่าย */
    }

    /* ทำให้ทุกปุ่มเสมอกันแนวกลาง */
    .status-step .status-btn,
    .status-step .status-badge {
        display: inline-block;
    }

    .status-badge {
        background-color: #4b4bc2;
        color: white;
        font-size: 12px;
        padding: 2px 6px;
        border-radius: 4px;
        white-space: nowrap;
        position: absolute;
        top: 10%;
        left: 85%;
        transform: translateY(-50%);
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
</style>
@endsection
@section('content')
<!-- Navigation Bar -->
@include('layouts.intern.navbar')

<div class="application_info_container">
    <div class="info-card">
        <div class="info-row">
            <div class="outer-circle ">
                <div class="inner-circle ">
                    <strong><span>Intern</span></strong>
                </div>
            </div>
            <div>
                <p><strong style="margin-right:20px;"><span data-translate="FIRST NAME">FIRST NAME</span></strong> {{ $application->intern->first_name }}</p>
                <p><strong stylel="margin-right:20px;"><span data-translate="EMAIL ADDRESS">EMAIL ADDRESS</span></strong> {{ $application->intern->email }}</p>
            </div>
            <div>
                <p><strong style="margin-right:20px;"><span data-translate="LAST NAME">LAST NAME</span></strong> {{ $application->intern->last_name }}</p>
                <p><strong style="margin-right:20px;"><span data-translate="PHONE NUMBER">PHONE NUMBER</span></strong> {{ $application->intern->phone_number }}</p>
            </div>
        </div>
        <div class="info-row">
            <div style="text-align:center;">
                <p><strong style="font-size:26px;">{{ $application->application_id }}</strong><br /><span data-translate="application ID">application ID</span></p>
            </div>
            <div style="text-align:center;">
                <p><strong style="font-size:26px;">{{ $application->program->title }}</strong><br /><span data-translate="position">position</span></p>
            </div>
            <div style="text-align:center;">
                <p><strong style="font-size:26px;">{{ strtoupper($application->internship_type) }}</strong><br /><span data-translate="internship type">internship type</span></p>
            </div>
        </div>

        <!-- Status Progress Bar -->
        <div class="status-progress-container">
            @php
            // รวม status ที่อยากให้แสดงเป็น Step 3
            $statusForStep3 = ['request_document', 'confirm', 'cancel', 'reject'];

            // ถ้า status จริงตรงกับพวกนี้ → ให้ถือว่าเป็น request_document สำหรับ progress bar
            $normalizedStatus = in_array($application->status, $statusForStep3) ? 'request_document' : $application->status;

            $statusSteps = [
            'pending' => ['step' => 1, 'label' => 'Pending'],
            'request_application' => ['step' => 2, 'label' => 'Request Internship Application'],
            'request_document' => ['step' => 3, 'label' => 'Request Internship Document'],
            'acceptance_terms' => ['step' => 4, 'label' => 'Acceptance Terms'],
            'success' => ['step' => 5, 'label' => 'Success'],
            ];

            $currentStepIndex = array_search($normalizedStatus, array_keys($statusSteps));
            $stepsKeys = array_keys($statusSteps);
            @endphp

            @foreach ($statusSteps as $statusKey => $details)
            @php
            $stepIndex = array_search($statusKey, $stepsKeys);
            $isCurrent = $stepIndex == $currentStepIndex;
            $isCompleted = $stepIndex < $currentStepIndex;

                // ✅ เฉพาะ Step 3 ให้ลิงก์ไปตาม status จริง
                $step3Statuses=['request_document', 'confirm' , 'cancel' , 'reject' ];
                $step3LinkStatus=in_array($application->status, $step3Statuses) ? $application->status : $statusKey;
                @endphp

                <div class="status-step">
                    <a href="{{ route('intern.view_status', ['status' => $statusKey === 'request_document' ? $step3LinkStatus : $statusKey, 'id' => $application->application_id]) }}" style="text-decoration: none;">
                        <button class="status-btn {{ $isCurrent ? 'current' : ($isCompleted ? 'completed' : '') }}">
                            {{ $details['step'] }}
                        </button>
                    </a>
                    <p class="status-label">{{ $details['label'] }}</p>

                    @if ($isCurrent && $application->status_due_date)
                    @php
                    $dueDate = \Carbon\Carbon::parse($application->status_due_date);
                    $daysRemaining = \Carbon\Carbon::now()->diffInDays($dueDate, false);
                    @endphp
                    @if($application->status === 'pending')
                    <div class="status-badge">
                        {{ $daysRemaining >= 0 ? 'in ' . $daysRemaining . ' days' : abs($daysRemaining) . ' days ago' }}
                    </div>
                    @endif
                    @endif
                </div>
                @endforeach
        </div>
    </div>


</div>

<!-- Status Card -->
<div class="status-card">
    <h4 style="font-size:36px;" data-translate="PENDING">{{ strtoupper($application->status) }}</h4>
    <!-- ปุ่ม Dropdown เปลี่ยนสถานะ -->
    <div style="display: flex; align-items: center; gap: 15px; margin-top: 10px;">
        <!-- เปลี่ยน Status -->
        <form action="{{ route('intern.update_status') }}" method="POST" style="display: inline-flex; align-items: center;">
            @csrf
            <input type="hidden" name="application_id" value="{{ $application->application_id }}">
            <select name="status" onchange="this.form.submit()" class="form-select" style="width: auto;">
                <option disabled selected>Change Status</option>
                <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="request_application" {{ $application->status == 'request_application' ? 'selected' : '' }}>Request Application</option>
                <option value="cancel" {{ $application->status == 'cancel' ? 'selected' : '' }}>Cancel</option>
                <option value="reject" {{ $application->status == 'reject' ? 'selected' : '' }}>Reject</option>
            </select>
        </form>

        <!-- ตั้ง Due Date -->
        <form action="{{ route('intern.update_status') }}" method="POST" style="display: inline-flex; align-items: center;">
            @csrf
            <input type="hidden" name="application_id" value="{{ $application->application_id }}">
            <input type="date" name="status_due_date"
                value="{{ $application->status_due_date ?? now()->addDays(7)->format('Y-m-d') }}"
                style="padding: 4px; margin-right: 8px;">
            <button type="submit" class="btn btn-warning btn-sm">Set Due Date</button>
        </form>
    </div>
    <div class="status-description">
        <img src="{{ asset('assets/img/application_success.png') }}" style="width:200px;" alt="">
        <h3 style="font-weight:bolder;" data-translate="APPLICATION SUCCESSFUL">APPLICATION SUCCESSFUL</h3>
        <p style="font-size:18x;" data-translate="We have received your application!"><span></span>We have received your application! <br /><span data-translate="Please wait to proceed to the next step in a few days."></span></p>
    </div>
</div>
</div>
@endsection

@section('script')

@endsection