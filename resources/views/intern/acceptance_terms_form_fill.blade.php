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
        <h1 data-translate="ACCEPTANCE TERMS FORM">ACCEPTANCE TERMS FORM</h1>
        <!-- ✅ แสดง icon ถ้า done -->
        @if($task->status === 'done')
        <i class="bi bi-check2-square text-success"></i>
        @endif
        <a href="{{ route('intern.view_status', ['status' => 'acceptance_terms', 'id' => $task->application->application_id]) }}" style="border-radius:4px;" class="btn">
            <i class="bi bi-arrow-left-short"></i><span data-translate="Back">Back</span>
        </a>
    </div>
    <p class="duedate mt-0" data-translate="Due 2 days">Due 2 days</p>
    <p style="text-align:justify;" data-translate="This form outlines the essential terms and conditions for interns at Vanness Plus Consulting Co., Ltd. Interns must review, acknowledge, and agree to these terms, which cover work arrangements, confidentiality, compliance with company policies, and responsibility for assigned tasks during the internship.">This form outlines the essential terms and conditions for interns at Vanness Plus Consulting Co., Ltd. Interns must review, acknowledge, and agree to these terms, which cover work arrangements, confidentiality, compliance with company policies, and responsibility for assigned tasks during the internship.</p>
    <hr>

    <form action="{{ route('intern.acceptance_terms.submit', ['application_task_id' => $task->id]) }}" method="POST">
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