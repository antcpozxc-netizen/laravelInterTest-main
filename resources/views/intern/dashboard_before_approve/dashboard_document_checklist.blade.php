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
                    <h1 data-translate="DOCUMENT CHECKLIST">DOCUMENT CHECKLIST</h1>
                    @if($task->status === 'done')
                    <i class="bi bi-check2-square text-success"></i>
                    @endif
                    <a href="{{ route('intern.view-auth_status', ['status' => 'request_application', 'id' => $task->application->application_id]) }}" style="border-radius:4px;" class="btn">
                        <i class="bi bi-arrow-left-short"></i><span data-translate="Back">Back</span>
                    </a>
                </div>
                <p class="duedate mt-0" data-translate="Due today">Due today</p>
                <p data-translate="Greeting from Vanness Plus Consulting Co., Ltd.">Greeting from Vanness Plus Consulting Co., Ltd.</p>
                <p data-translate="Document checklist:">Document checklist:</p>
                <ol>
                    <li data-translate="A copy of ID card"> A copy of ID card</li>
                    <li data-translate="A copy of house registration"> A copy of house registration</li>
                    <li data-translate="Transcript"> Transcript</li>
                </ol>
                <p data-translate="In case of any further queries, please kindly feel free to contact us anytime.">In case of any further queries, please kindly feel free to contact us anytime.</p>
                <hr>
                <form id="uploadForm" enctype="multipart/form-data">
                    @csrf

                    <!-- ไฟล์ 1 -->
                    <h3 data-translate="YOUR COPY OF ID CARD">YOUR COPY OF ID CARD</h3>
                    <div class="input-group mb-1" data-field="id_card_file">
                        <label class="input-group-text file-label" for="fileInput1">
                            <i class="bi bi-file-earmark"></i>
                        </label>
                        <input type="text" class="form-control file-name" placeholder="Select the file to upload" readonly>
                        <input type="file" id="fileInput1" name="id_card_file" class="form-control file-input d-none" accept=".pdf">
                    </div>
                    <p class="mt-0 text-muted" style="font-size:12px;">*Supports size up to 10 MB (.pdf)</p>
                    <br>

                    <!-- ไฟล์ 2 -->
                    <h3 data-translate="YOUR COPY OF HOUSE REGISTRATION">YOUR COPY OF HOUSE REGISTRATION</h3>
                    <div class="input-group mb-1" data-field="house_reg_file">
                        <label class="input-group-text file-label" for="fileInput2">
                            <i class="bi bi-file-earmark"></i>
                        </label>
                        <input type="text" class="form-control file-name" placeholder="Select the file to upload" readonly>
                        <input type="file" id="fileInput2" name="house_reg_file" class="form-control file-input d-none" accept=".pdf">
                    </div>
                    <p class="mt-0 text-muted" style="font-size:12px;">*Supports size up to 10 MB (.pdf)</p>
                    <br>

                    <!-- ไฟล์ 3 -->
                    <h3 data-translate="YOUR TRANSCRIPT">YOUR TRANSCRIPT</h3>
                    <div class="input-group mb-1" data-field="transcript_file">
                        <label class="input-group-text file-label" for="fileInput3">
                            <i class="bi bi-file-earmark"></i>
                        </label>
                        <input type="text" class="form-control file-name" placeholder="Select the file to upload" readonly>
                        <input type="file" id="fileInput3" name="transcript_file" class="form-control file-input d-none" accept=".pdf">
                    </div>
                    <p class="mt-0 text-muted" style="font-size:12px;">*Supports size up to 10 MB (.pdf)</p>
                    <br>

                    <!-- ปุ่มส่ง -->
                    <button id="sendButton" type="button" class="btn mb-3" style="background-color:#474bc2;color:white; border-radius:4px;" data-translate="Send">Send</button>
                </form>
            </div>
        </div>

    </div>

</div>
@endsection

@section('script')
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        const uploadUrl = "{{ route('intern.document_checklist.submit', ['task_id' => $task->id]) }}";
        const csrfToken = document.querySelector('input[name="_token"]').value;

        // ✅ ดึงรายการไฟล์ที่อัปโหลดแล้วมาจาก Blade
        // const uploadedTypes = @json($uploadedTypes ?? []);
        const uploadedTypes = {!! json_encode($uploadedTypes ?? []) !!};

        document.querySelectorAll('.input-group').forEach((group) => {
            const fieldName = group.getAttribute('data-field');
            const fileInput = group.querySelector('.file-input');
            const textInput = group.querySelector('.file-name');
            const label = group.querySelector('.input-group-text');

            // ✅ ถ้าอัปโหลดไปแล้ว ให้ปิด input ช่องนี้
            if (
                (fieldName === 'id_card_file' && uploadedTypes.includes('id_card')) ||
                (fieldName === 'house_reg_file' && uploadedTypes.includes('house_registration')) ||
                (fieldName === 'transcript_file' && uploadedTypes.includes('transcript'))
            ) {
                fileInput.disabled = true;
                textInput.readOnly = true;
                group.style.opacity = 0.6;
                return; // ไม่ต้อง set event
            }

            // Event: คลิกเพื่อเลือกไฟล์
            group.addEventListener('click', function() {
                if (!fileInput.disabled) {
                    fileInput.click();
                }
            });

            label.addEventListener('click', function(event) {
                event.stopPropagation();
                if (!fileInput.disabled) {
                    fileInput.click();
                }
            });

            fileInput.addEventListener('change', function() {
                console.log('selected:', this.files[0]?.name); // 👈 debug เพิ่มเติม
                textInput.value = this.files.length > 0 ? this.files[0].name : "Select the file to upload";
            });
        });

        document.getElementById('sendButton').addEventListener('click', async function() {
            const inputGroups = document.querySelectorAll('.input-group');
            let uploadCount = 0;

            for (const group of inputGroups) {
                const fieldName = group.getAttribute('data-field');
                const fileInput = group.querySelector('.file-input');
                const textInput = group.querySelector('.file-name');

                if (!fileInput.disabled && fileInput.files.length > 0) {
                    const formData = new FormData();
                    formData.append('_token', csrfToken);
                    formData.append(fieldName, fileInput.files[0]);

                    try {
                        const response = await fetch(uploadUrl, {
                            method: 'POST',
                            body: formData
                        });

                        if (!response.ok) {
                            throw new Error(`Failed to upload ${fieldName}`);
                        }

                        // Disable ช่องที่อัปโหลด
                        fileInput.disabled = true;
                        textInput.readOnly = true;
                        group.style.opacity = 0.6;
                        uploadCount++;

                    } catch (error) {
                        alert(`Error uploading ${fieldName}: ` + error.message);
                        return;
                    }
                }
            }

            if (uploadCount > 0) {
                alert('Uploaded successfully!');
                location.reload(); // 🔁 refresh เพื่ออัปเดตช่องที่อัปโหลดแล้ว
            } else {
                alert('Please select at least one file to upload.');
            }
        });
    });
</script>
@endsection