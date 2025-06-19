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
        color: white;
    }
</style>
@endsection


@section('content')
<!-- Navigation Bar -->
@include('layouts.intern.navbar')


<div class="container mt-5">
    <p class="badge" style="font-weight:bold; background-color: #d1d1f0; color: black;">
        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
    </p>
    <div class="header-content mb-0">
        <h1 data-translate="DOCUMENT CHECKLIST">DOCUMENT CHECKLIST</h1>
        @if($task->status === 'done')
        <i class="bi bi-check2-square text-success"></i>
        @endif
        <a href="{{ route('intern.view_status', ['status' => 'request_application', 'id' => $task->application->application_id]) }}" style="border-radius:4px;" class="btn">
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
    @endsection

    @section('script')
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const uploadUrl = "{{ route('intern.document_checklist.submit', ['task_id' => $task->id]) }}";
            const csrfToken = document.querySelector('input[name="_token"]').value;

            // ✅ ดึงรายการไฟล์ที่อัปโหลดแล้วมาจาก Blade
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