@extends('layouts.dashboard_before_approve.internLayout')

@section('styles')
<style>
    body {
        background-color: #ffffff;
        font-family: Arial, sans-serif;
    }

    .notification-badge {
        font-size: 12px;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .notification-menu {
        width: 300px;
        /* Adjust width as needed */
        padding: 10px;
        border-radius: 8px;
    }

    .notification-item {
        font-size: 14px;
    }

    .notification-item .btn-link {
        font-size: 10px;
        /* Adjust icon size */
        color: #6c757d;
        /* Adjust icon color */
        border: none;
    }

    .notification-item .btn-link:hover {
        color: #474BC2;
        /* Change color on hover */
    }


    .notification-item button {
        color: #000;
        border: 1px solid black;
        padding: 5px;
        font-size: 10px;
        border-radius: 4px;
    }

    .notification-item p {
        margin: 0;
        font-size: 14px;
        color: #000;
    }

    .notification-item small {
        font-size: 12px;
        color: #888;
    }



    .notification-item .dropdown-divider {
        margin: 8px 0;
    }


    .notification-item p::before {
        content: '•';
        font-size: 20px;
        color: green;
        margin-right: 8px;
        vertical-align: middle;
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

    .card#search-card .btn {
        padding: 6px 6px;
        font-size: 0.9rem;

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

    .dropdown-header {
        color: #000;
    }


    .my-board-centered {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 300px;
        /* Adjust height if needed */
    }

    .board-card-updated {
        background-color: white !important;
        box-shadow: none !important;
    }

    .my-board-card {
        background-color: #f8f9fc;
        padding: 20px;
        border-radius: 4px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .onboard-btn {
        background-color: #fff;
        color: #000;
        font-weight: bold;
        border: 1px solid #000;
        border-radius: 4px;
        padding: 8px 20px;
    }


    .sub-card {
        background-color: #d1d1f0;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        text-align: left;
        /* Align text to the left */
        justify-content: space-between;

        height: 100%;

    }

    .row {
        row-gap: 20px;
    }

    .col-6.col-md-3 {
        display: flex;
        flex-direction: column;
        justify-content: stretch;
    }

    .icon-circle {
        width: 50px;
        height: 50px;
        background-color: #b1bbe7;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 10px auto;
        font-size: 20px;
        color: #fff;
    }

    .sub-card h6 {
        font-weight: bold;
        margin-top: 15px;
        margin-bottom: 10px;
    }

    .sub-card p {
        font-size: 14px;
        margin-bottom: 5px;
    }

    .sub-card small {
        font-size: 12px;
        display: block;
        margin-top: auto;
    }

    .indent-text {
        display: flex;
        align-items: center;
        text-indent: -10px;
        margin-left: 15px;
    }

    .bullet-point {
        margin-right: 1px;
        width: 6px;
        height: 6px;
        background-color: #000;
        border-radius: 50%;
        display: inline-block;

    }

    #datepicker_btn {
        width: 180px;
        height: 30px;
    }

    #filter-btn {
        width: 100px;
        height: 30px;
    }

    table {
        border-radius: 4px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }


    /* td span {
        padding-right: 9px;
        padding-left: 9px;
        padding-top: 3px;
        padding-bottom: 3px;
        width: 40px;
        background-color: #474BC2;
        color: white;
        text-align: center;
        border-radius: 4px;
    } */

    td#status span {
        padding-right: 9px;
        padding-left: 9px;
        padding-top: 3px;
        padding-bottom: 3px;
        width: 40px;
        background-color: #74DE6080;
        color: #359C22;
        text-align: center;
        border-radius: 4px;
    }

    .custom-dropdown {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding: 6px;
        background: #f5f7ff;
        border-radius: 10px;
        position: absolute;
        z-index: 10;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }

    .custom-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        border-radius: 8px;
        padding: 6px 10px;
        transition: 0.2s ease;
    }

    .custom-option:hover {
        background-color: #e0e7ff;
    }

    .site-type-remote {
        padding: 3px 9px;
        background-color: #BE9DFE80;
        color: #8165B7;
        border: 1px solid #8165B7;
        text-align: center;
        border-radius: 4px;
        font-size: 14px;
        display: inline-block;
        width: fit-content;
    }

    .site-type-onsite {
        padding: 3px 9px;
        background-color: #FEC79D80;
        color: #C35C18;
        border: 1px solid #C35C18;
        text-align: center;
        border-radius: 4px;
        font-size: 14px;
        display: inline-block;
        width: fit-content;
    }

    .selected-icon {
        color: #474BC2;
        font-size: 1.2rem;
    }

    /* ไม่จำเป็นต้องปิด icon อีกต่อไปถ้าไม่ได้แทรก */
    .custom-dropdown-wrapper .dropdown-toggle .selected-icon,
    .custom-dropdown-wrapper .dropdown-toggle .bi-check2,
    .custom-dropdown-wrapper .dropdown-toggle .bi-caret-down-fill {
        display: none !important;
    }

    .custom-dropdown-wrapper .dropdown-toggle::after {
        display: none !important;
        content: none !important;
    }

    .submit-btn {
        width: 100px;
        height: 25px;
        font-size: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 1px solid black;
        background-color: #fff;
        border-radius: 4px;
    }

    td#holiday {
        text-align: center;
        font-weight: bold;
    }

    .muted-row {
        background-color: rgba(0, 0, 0, 0.1);
        /* Muted light gray background */
        color: #6c757d;
        /* Optional: Muted text color */
    }

    /* Ensure the table fits within its container */
    table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        margin: 0;
        /* No extra margin */
    }

    /* Align tfoot inside the table */
    tfoot td {
        border-top: 1px solid #F3F5FC;
        /* Match table border */
        background-color: #eef3fb;
        /* Match table background */
        padding: 10px;
    }

    /* Pagination container styling */
    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        margin: 0 auto;
    }

    .pagination-container button {
        padding: 5px 10px;
        border: 1px solid #ccc;
        background-color: #f9f9f9;
        cursor: pointer;
        border-radius: 4px;
        font-size: 14px;
    }

    .pagination-container button:disabled {
        background-color: #e0e0e0;
        cursor: not-allowed;
    }

    .pagination-container select {
        padding: 5px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }


    .pagination-inline {
        display: flex;
        /* Enable flexbox layout */
        justify-content: center;
        /* Center the buttons horizontally */
        align-items: center;
        /* Align buttons vertically */
        gap: 10px;
        /* Space between the elements */
    }

    .pagination-inline button {
        padding: 5px 10px;
        border: 1px solid #ccc;
        background-color: #f9f9f9;
        cursor: pointer;
        border-radius: 4px;
        font-size: 14px;
    }

    .pagination-inline button:disabled {
        background-color: #e0e0e0;
        cursor: not-allowed;
    }

    .pagination-inline #paginationButtons {
        display: flex;
        /* Ensure dynamic page buttons are inline */
        gap: 5px;
        /* Add spacing between dynamic page buttons */
    }

    .time-input {
        background-color: #474BC2;
        color: white;
        border: none;
        text-align: center;
        padding: 5px;
        border-radius: 4px;
        width: 80px;
    }

    /* Placeholder styling */
    .time-input::placeholder {
        color: white;
    }

    /* Success state */
    .time-input.success {
        background-color: #474BC2;
        color: white;
        border: none;
        text-align: center;
        padding: 5px;
        border-radius: 4px;
        width: 80px;
    }

    /* Error state */
    .time-input.error {
        background-color: #f8d7da;
        /* Light red */
        color: #721c24;
        /* Dark red text */
    }

    /* 🔒 ซ่อนไอคอนก่อนกด Edit */
    input[type="time"].hide-icon::-webkit-calendar-picker-indicator {
        display: none;
    }

    /* ✅ สไตล์ปกติของปุ่มเวลา */
    input[type="time"].time-input {
        width: 63px;
        padding: 4px 1px;
        font-size: 12px;
        border-radius: 6px;
        border: none;
        background-color: #474BC2;
        color: #fff;
        font-weight: bold;
        transition: all 0.3s ease;
        text-align: center;
    }

    /* ✅ เมื่อ Edit → เปลี่ยนพื้นหลังให้ต่างออก (ไม่จำเป็นต้องขยายถ้าไม่ต้องการ) */
    input[type="time"].time-input:enabled {
        background-color: #474BC2;
        color: #fff;
    }

    /* ไอคอนเวลาเป็นสีขาว */
    input[type="time"].time-input:enabled::-webkit-calendar-picker-indicator {
        filter: invert(1);
    }

    #submit-bar {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    #submit-bar .btn span {
        font-weight: 500;
    }


    .custom-checkbox {
        appearance: none;
        -webkit-appearance: none;
        background-color: #fff;
        border: 1px solid #e0e0e0;
        /* ขอบปกติ */
        border-radius: 4px;
        width: 16px;
        height: 16px;
        cursor: pointer;
        display: inline-block;
        position: relative;
        transition: all 0.2s ease;
        margin-left: 8px;
        margin-top: 3px;
    }

    .custom-checkbox:checked {
        border-color: #3D42D9;
        /* สีฟ้าเมื่อกด */
    }

    .custom-checkbox:checked::after {
        content: '';
        position: absolute;
        left: 5px;
        top: 1px;
        width: 5px;
        height: 10px;
        border: solid #3D42D9;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    .per-page-select {
        width: 40px;
        height: 28px;
        padding: 2px 6px;
        border: 1px solid #bbb;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 500;
        color: #222;
        background-color: #fff;

        appearance: none;
        -webkit-appearance: none;

        background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1L6 6L11 1' stroke='%23999' stroke-width='1.5'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 4px center;
        background-size: 10px 6px;
        line-height: 1.2;
    }


    .custom-pagination .page-item {
        margin: 0 4px;
    }

    /* ปรับ style ทั่วไปของ page link */
    .custom-pagination .page-link {
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 4px 10px;
        font-weight: 500;
        font-size: 14px;
        color: #222;
        background-color: white;
        transition: all 0.2s;
    }

    /* ปุ่ม active */
    .custom-pagination .page-item.active .page-link {
        background-color: #474BC2;
        color: white;
        border-color: #474BC2;
    }

    /* ปุ่ม disabled (เช่น Previous ที่กดไม่ได้) */
    .custom-pagination .page-item.disabled .page-link {
        color: #bbb;
        background-color: transparent;
        border-color: transparent;
        pointer-events: none;
    }

    /* ❌ ลบกรอบเฉพาะปุ่ม Previous/Next */
    .custom-pagination .page-item.previous .page-link,
    .custom-pagination .page-item.next .page-link {
        border: none !important;
        background-color: transparent;
        padding: 4px 10px;
        color: #222;
    }

    /* เพิ่ม hover */
    .custom-pagination .page-item.previous .page-link:hover,
    .custom-pagination .page-item.next .page-link:hover {
        color: #474BC2;
    }

    /* ✅ ทำให้ปุ่ม Previous/Next เป็นสีจางเมื่อ disabled */
    .custom-pagination .page-item.previous.disabled .page-link,
    .custom-pagination .page-item.next.disabled .page-link {
        color: #bbb !important;
        pointer-events: none;
    }

    .ellipsis-text {
        white-space: nowrap;
        /* ไม่ขึ้นบรรทัดใหม่ */
        overflow: hidden;
        /* ตัดส่วนเกินออก */
        text-overflow: ellipsis;
        /* แสดง ... */
        max-width: 100%;
        /* จำกัดความกว้างไม่ให้ล้น cell */
        display: block;
        /* ให้แน่ใจว่าควบคุม layout ได้ */
    }

    .calendar-row>td {
        background-color: #f5f5f5 !important;
    }

    /* #mytable td {
        vertical-align: middle;
    } */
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

        <div class="col-md-8 content" style="margin-left: 20px;">
            <form method="POST" action="{{ route('intern.timesheet.submit') }}">
                @csrf
                <div class="card">
                    <h3 class="fw-bold">TIMESHEET</h3>
                    <p>Filling in the Timesheet records the start and end times of the day's work and to submit a Timesheet every week.</p>
                </div>
                <div id="search-card" class="card p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <!-- ชื่อหัวข้อ -->
                        <h5 class="fw-bold mb-0">TIME ATTENDANCE REPORT</h5>

                        <!-- ปุ่มเลื่อนเดือน -->
                        <div class="d-flex align-items-center rounded px-2 py-1" style="background-color: #ffffff; box-shadow: 0 0 4px rgba(0,0,0,0.1); border-radius: 10px;">
                            <!-- ปุ่มย้อนเดือน -->
                            <button type="button" class="btn btn-sm btn-primary me-2 p-1 d-flex justify-content-center align-items-center"
                                style="width: 22px; height: 22px;" onclick="changeMonth(-1)">
                                <i class="bi bi-chevron-left" style="font-size: 14px;"></i>
                            </button>

                            <!-- เดือนแบบชื่อเต็ม -->
                            <span id="month-display" class="fw-bold text-dark" style="min-width: 100px; text-align: center;">
                                {{ \Carbon\Carbon::parse($selectedMonth)->locale('en')->isoFormat('MMMM YYYY') }}
                            </span>

                            <!-- ปุ่มถัดไปเดือน -->
                            <button type="button" class="btn btn-sm btn-primary ms-2 p-1 d-flex justify-content-center align-items-center"
                                style="width: 22px; height: 22px;" onclick="changeMonth(1)">
                                <i class="bi bi-chevron-right" style="font-size: 14px;"></i>
                            </button>
                        </div>

                    </div>
                </div>


                <div class="col-md-12">
                    <table id="mytable" class="table table-sm" style="border: 1px solid #F3F5FC; border-radius: 4px; width: 100%; table-layout: fixed;">
                        <thead>
                            <tr style="height: 50px;">
                                <th style="width: 5%; vertical-align: middle;"><input type="checkbox" name="selectalls" id="selectalls" class="form-check-input selectalls ms-2 mb-1" /></th>
                                <th style="width: 15%; vertical-align: middle;">Date</th>
                                <th style="width: 10%; vertical-align: middle;">Time In</th>
                                <th style="width: 10%; vertical-align: middle;">Time Out</th>
                                <th style="width: 40%; vertical-align: middle;">Description</th>
                                <th style="width: 20%; vertical-align: middle;">Site Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dates as $date)
                            @php
                            $calendarEntry = $calendar[$date] ?? null;
                            $timesheet = $timesheets[$date] ?? null;
                            $carbon = \Carbon\Carbon::parse($date);
                            $type = optional($timesheet)->work_type;
                            @endphp
                            <tr class="{{ isset($calendar[$date]) ? 'calendar-row' : '' }}">
                                {{-- ✅ Checkbox --}}
                                <td class="align-middle py-2">
                                    @if (!$calendarEntry)
                                    <input type="checkbox" name="selected_dates[]" value="{{ $date }}" class="custom-checkbox date-checkbox" data-date="{{ $date }}">
                                    @endif
                                </td>

                                {{-- ✅ Date --}}
                                <td class="align-middle py-2">{{ $carbon->format('jS F Y') }}</td>

                                @if ($calendarEntry)
                                {{-- ✅ Calendar Day: Holiday or Weekend --}}
                                <td class="align-middle py-2"></td>
                                <td class="align-middle py-2"></td>
                                <td class="text-muted align-middle py-2">{{ $calendarEntry->type }}</td> {{-- 👈 แสดง type ที่ช่อง Description --}}
                                <td></td>
                                @else
                                {{-- ✅ Workable Day --}}
                                <td class="align-middle py-2">
                                    <input type="time"
                                        name="check_in[{{ $date }}]"
                                        value="{{ $timesheet->check_in ?? '00:00' }}"
                                        data-original-value="{{ $timesheet->check_in ?? '00:00' }}"
                                        class="form-control time-in time-input hide-icon"
                                        disabled>
                                </td>

                                <td class="align-middle py-2">
                                    <input type="time"
                                        name="check_out[{{ $date }}]"
                                        value="{{ $timesheet->check_out ?? '00:00' }}"
                                        data-original-value="{{ $timesheet->check_out ?? '00:00' }}"
                                        class="form-control time-out time-input hide-icon"
                                        disabled>
                                </td>

                                <td class="align-middle py-2">
                                    <div class="comment-text ellipsis-text" data-date="{{ $date }}">
                                        {{ $timesheet->comment ?? 'Type task and press enter...' }}
                                    </div>
                                    <input type="text"
                                        name="comment[{{ $date }}]"
                                        value="{{ $timesheet->comment ?? '' }}"
                                        data-original-value="{{ $timesheet->comment ?? '' }}"
                                        class="form-control comment-field d-none"
                                        placeholder="Type task and press enter...">
                                </td>

                                <td class="align-middle py-2">
                                    <div class="custom-dropdown-wrapper" data-date="{{ $date }}">
                                        {{-- ป้ายที่คลิกได้ --}}
                                        <div class="dropdown-toggle" style="cursor: pointer;">
                                            @if ($type === 'remote')
                                            <span class="site-type-remote">Work From Home</span>
                                            @elseif ($type === 'onsite')
                                            <span class="site-type-onsite">Office</span>
                                            @else
                                            <span class="site-type-onsite">Office</span>
                                            @endif
                                        </div>

                                        {{-- ตัวเลือก dropdown ซ่อนก่อน --}}
                                        <div class="custom-dropdown d-none">
                                            <div class="custom-option {{ $type === 'onsite' ? 'selected' : '' }}" data-value="onsite">
                                                <span class="site-type-onsite">Office</span>
                                                @if($type === 'onsite') <i class="bi bi-check2 selected-icon"></i> @endif
                                            </div>
                                            <div class="custom-option {{ $type === 'remote' ? 'selected' : '' }}" data-value="remote">
                                                <span class="site-type-remote">Work From Home</span>
                                                @if($type === 'remote') <i class="bi bi-check2 selected-icon"></i> @endif
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ตัวจริงที่จะส่งค่า --}}
                                    <select name="work_type[{{ $date }}]" class="real-select d-none"
                                        data-original-value="{{ $type ?? 'onsite' }}" disabled>
                                        <option value="onsite" {{ $type === 'onsite' ? 'selected' : '' }}>Office</option>
                                        <option value="remote" {{ $type === 'remote' ? 'selected' : '' }}>Work From Home</option>
                                    </select>
                                </td>


                                @endif
                            </tr>
                            @endforeach
                        </tbody>


                        <tfoot>
                            <tr>
                                <td colspan="6" class="text-center">
                                    <div class="pagination-container d-flex justify-content-between align-items-center">

                                        <!-- ✅ Days per page (ดูเหมือนอยู่ในฟอร์มหลัก แต่ใช้ JS) -->
                                        <div class="ms-2">
                                            <span class="text-dark fw-medium">Days per page</span>
                                            <select id="perPageSelect"
                                                onchange="submitPerPage()"
                                                class="per-page-select ms-2">
                                                <option value="6" {{ $perPage == 6 ? 'selected' : '' }}>6</option>
                                                <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                                                <option value="20" {{ $perPage == 20 ? 'selected' : '' }}>20</option>
                                                <option value="31" {{ $perPage == 31 ? 'selected' : '' }}>All</option>
                                            </select>
                                        </div>

                                        <!-- ✅ Pagination -->
                                        <div>
                                            <ul class="pagination custom-pagination justify-content-center mb-0">

                                                {{-- Previous --}}
                                                <li class="page-item previous {{ $page == 1 ? 'disabled' : '' }}">
                                                    <a class="page-link" href="{{ $page > 1 ? route('intern.attendance', ['month' => $selectedMonth, 'page' => $page - 1, 'per_page' => $perPage]) : '#' }}">
                                                        <i class="bi bi-chevron-left"></i> <span>Previous</span>
                                                    </a>
                                                </li>

                                                {{-- Page numbers --}}
                                                @for ($i = 1; $i <= $totalPages; $i++)
                                                    @if ($i==1 || $i==$totalPages || abs($i - $page) <=1)
                                                    <li class="page-item {{ $i == $page ? 'active' : '' }}">
                                                    <a class="page-link" href="{{ route('intern.attendance', ['month' => $selectedMonth, 'page' => $i, 'per_page' => $perPage]) }}">{{ $i }}</a>
                                                    </li>
                                                    @elseif ($i == 2 && $page > 3)
                                                    <li class="page-item disabled"><span class="page-link">…</span></li>
                                                    @elseif ($i == $totalPages - 1 && $page < $totalPages - 2)
                                                        <li class="page-item disabled"><span class="page-link">…</span></li>
                                                        @endif
                                                        @endfor

                                                        {{-- Next --}}
                                                        <li class="page-item next {{ $page == $totalPages ? 'disabled' : '' }}">
                                                            <a class="page-link" href="{{ $page < $totalPages ? route('intern.attendance', ['month' => $selectedMonth, 'page' => $page + 1, 'per_page' => $perPage]) : '#' }}">
                                                                <span>Next</span> <i class="bi bi-chevron-right"></i>
                                                            </a>
                                                        </li>

                                            </ul>
                                        </div>

                                    </div>
                                </td>
                            </tr>
                        </tfoot>


                    </table>
                </div>

                <div id="submit-bar" class="d-none mt-3 px-3 py-1 bg-white shadow-sm border rounded-pill d-inline-flex align-items-center gap-3">
                    <span id="selected-count" class="d-flex align-items-center gap-1">
                        <i class="bi bi-check-square text-dark"></i>
                        <span class="fw-semibold">0 Days</span>
                    </span>

                    <!-- ✅ เส้นแบ่ง -->
                    <div class="vr" style="height: 24px;"></div>

                    <!-- ✅ ปุ่ม Edit -->
                    <button type="button" id="enable-edit" class="btn btn-light d-flex align-items-center gap-1 border">
                        <i class="bi bi-pencil"></i>
                        <span>Edit</span>
                    </button>

                    <!-- ✅ ปุ่ม Submit -->
                    <button type="submit" class="btn btn-light d-flex align-items-center gap-1 border">
                        <i class="bi bi-upload"></i>
                        <span>Submit</span>
                    </button>

                    <!-- ✅ ปุ่ม Cancel -->
                    <button type="button" id="cancel-edit" class="btn btn-light border rounded-circle p-0 d-flex justify-content-center align-items-center" style="width: 30px; height: 30px;">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <input type="hidden" name="per_page" id="perPageHidden" value="{{ $perPage }}">
            </form>
            <!-- ✅ Hidden form for JS submit -->
            <form id="hiddenPerPageForm" method="GET" action="{{ route('intern.attendance') }}" style="display: none;">
                <input type="hidden" name="month" value="{{ $selectedMonth }}">
                <input type="hidden" name="page" value="1">
                <input type="hidden" name="per_page" id="hiddenPerPageInput" value="{{ $perPage }}">
            </form>
            <!-- ✅ Hidden form for month change -->
            <form id="monthForm" method="GET" action="{{ route('intern.attendance') }}" style="display: none;">
                <input type="hidden" name="month" id="monthInput" value="{{ $selectedMonth }}">
                <input type="hidden" name="page" value="1">
                <input type="hidden" name="per_page" value="{{ $perPage }}">
            </form>
        </div>
    </div>

</div>

@endsection

<script>
    function changeMonth(step) {
        const monthInput = document.getElementById('monthInput');
        const current = new Date(monthInput.value + '-01'); // 'YYYY-MM'
        current.setMonth(current.getMonth() + step);

        const newMonth = current.toISOString().slice(0, 7); // YYYY-MM
        monthInput.value = newMonth;
        document.getElementById('monthForm').submit();
    }
</script>

<script>
    // alert("JS loaded ✅"); // ✅ แค่เช็กว่า script โหลดจริงไหม
    function submitPerPage() {
        const select = document.getElementById('perPageSelect');
        const input = document.getElementById('hiddenPerPageInput');
        const form = document.getElementById('hiddenPerPageForm');

        input.value = select.value;
        form.submit();
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const checkboxes = document.querySelectorAll('.date-checkbox');
        const submitBar = document.getElementById('submit-bar');
        const selectedCount = document.getElementById('selected-count');
        const editBtn = document.getElementById('enable-edit');
        const cancelBtn = document.getElementById('cancel-edit');

        // ✅ อัปเดตแถบ Submit
        function updateSubmitBar() {
            const checked = document.querySelectorAll('.date-checkbox:checked');
            selectedCount.querySelector('span').textContent = `${checked.length} Day${checked.length > 1 ? 's' : ''}`;
            submitBar.classList.toggle('d-none', checked.length === 0);
        }

        // ✅ ตรวจจับติ๊ก/ยกเลิก
        checkboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                const date = cb.getAttribute('data-date');
                const checkIn = document.querySelector(`input[name='check_in[${date}]']`);
                const checkOut = document.querySelector(`input[name='check_out[${date}]']`);
                const comment = document.querySelector(`input[name='comment[${date}]']`);
                const workType = document.querySelector(`select[name='work_type[${date}]']`);

                if (!cb.checked) {
                    // ✅ Reset input field
                    [checkIn, checkOut, comment].forEach(input => {
                        input.disabled = true;
                        input.classList.add('hide-icon');

                        // ✅ ซ่อน input comment + แสดงข้อความ
                        if (input.name.startsWith('comment')) {
                            input.classList.add('d-none');
                            const date = cb.getAttribute('data-date');
                            const commentText = document.querySelector(`.comment-text[data-date='${date}']`);
                            if (commentText) commentText.classList.remove('d-none');
                        }

                        if (input.dataset.originalValue !== undefined) {
                            input.value = input.dataset.originalValue;
                        }
                    });

                    // ✅ Reset select value
                    if (workType) {
                        workType.disabled = true;
                        if (workType.dataset.originalValue !== undefined) {
                            workType.value = workType.dataset.originalValue;
                        }
                    }

                    // ✅ ซ่อน dropdown + reset toggle ป้าย
                    const wrapper = document.querySelector(`.custom-dropdown-wrapper[data-date="${date}"]`);
                    if (wrapper) {
                        const dropdown = wrapper.querySelector('.custom-dropdown');
                        const toggle = wrapper.querySelector('.dropdown-toggle');
                        const select = wrapper.nextElementSibling;

                        toggle.classList.remove('dropdown-clickable');
                        dropdown.classList.add('d-none');

                        const original = select?.dataset.originalValue || 'onsite';
                        toggle.innerHTML = (original === 'remote') ?
                            `<span class="site-type-remote">Work From Home</span>` :
                            `<span class="site-type-onsite">Office</span>`;
                    }
                }

                updateSubmitBar();
            });
        });

        // ✅ กด Edit → เปิดฟอร์ม + แสดง icon
        editBtn.addEventListener('click', () => {
            document.querySelectorAll('.date-checkbox:checked').forEach(cb => {
                const date = cb.getAttribute('data-date');
                const checkIn = document.querySelector(`input[name='check_in[${date}]']`);
                const checkOut = document.querySelector(`input[name='check_out[${date}]']`);
                const commentInput = document.querySelector(`input[name='comment[${date}]']`);
                const commentText = document.querySelector(`.comment-text[data-date='${date}']`);
                const workType = document.querySelector(`select[name='work_type[${date}]']`);

                [checkIn, checkOut, commentInput].forEach(input => {
                    input.disabled = false;
                    input.classList.remove('hide-icon');
                });

                if (workType) {
                    workType.disabled = false;
                }

                // ✅ แสดง input ซ่อนข้อความ
                if (commentInput && commentText) {
                    commentInput.classList.remove('d-none');
                    commentText.classList.add('d-none');
                }
            });
        });


        // ✅ Custom Work Type Dropdown: เปิด dropdown เมื่อคลิกที่ป้าย
        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            toggle.addEventListener('click', function() {
                if (!this.classList.contains('dropdown-clickable')) return;

                const wrapper = this.closest('.custom-dropdown-wrapper');
                const dropdown = wrapper.querySelector('.custom-dropdown');
                dropdown.classList.toggle('d-none');
            });
        });

        // ✅ Custom Option Select (Office / Remote)
        document.querySelectorAll('.custom-option').forEach(option => {
            option.addEventListener('click', function() {
                const value = this.dataset.value;
                const wrapper = this.closest('.custom-dropdown-wrapper');
                const select = wrapper.nextElementSibling;
                const toggle = wrapper.querySelector('.dropdown-toggle');

                // ล้าง icon เดิมก่อน
                wrapper.querySelectorAll('.custom-option').forEach(opt => {
                    opt.classList.remove('selected');
                    const icon = opt.querySelector('.selected-icon');
                    if (icon) icon.remove();
                });

                // เลือกใหม่
                this.classList.add('selected');
                this.insertAdjacentHTML('beforeend', `<i class="bi bi-check2 selected-icon"></i>`);

                // ซ่อน dropdown
                wrapper.querySelector('.custom-dropdown').classList.add('d-none');

                // อัปเดตป้าย + ค่าใน select จริง
                toggle.innerHTML = this.innerHTML;
                if (select) {
                    select.value = value;
                }
            });
        });

        // ✅ หลังจากกด Edit → เปิดสิทธิ์คลิกป้าย + เปิด select จริง
        editBtn.addEventListener('click', () => {
            document.querySelectorAll('.date-checkbox:checked').forEach(cb => {
                const date = cb.getAttribute('data-date');
                const wrapper = document.querySelector(`.custom-dropdown-wrapper[data-date="${date}"]`);
                const toggle = wrapper?.querySelector('.dropdown-toggle');
                const select = wrapper?.nextElementSibling;

                if (toggle) toggle.classList.add('dropdown-clickable');
                if (select) select.disabled = false;
            });
        });

        // ❌ Cancel → รีโหลดทั้งหมด
        cancelBtn.addEventListener('click', () => {
            location.reload();
        });

        function submitPerPage() {
            const perPageSelect = document.getElementById('perPageSelect');
            const perPageHidden = document.getElementById('perPageHidden');

            perPageHidden.value = perPageSelect.value;
            document.querySelector('form').submit(); // ✅ ใช้ submit ฟอร์ม
        }

    });
</script>






<!-- Js SheetJS (xlsx) -->
<!-- <script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script> -->
<!-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuItems = document.querySelectorAll('.menu-item');

        // Load active menu from localStorage on page load
        const activePage = localStorage.getItem('activeMenu');
        if (activePage) {
            menuItems.forEach(menu => {
                if (menu.getAttribute('href') === activePage) {
                    menu.classList.add('active');
                    const icon = menu.querySelector('i');
                    if (icon) {
                        icon.style.color = 'white'; // Keep icon white
                    }
                }
            });
        }

        menuItems.forEach(item => {
            item.addEventListener('click', function(event) {
                // Store active menu item in localStorage before navigation
                localStorage.setItem('activeMenu', this.getAttribute('href'));
            });
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        const notificationBadge = document.querySelector('.notification-badge');
        const notificationDropdown = document.querySelector('.notification-menu');

        // Simulate notifications
        const notifications = [{
                title: "Welcome onboard for UX/UI Designer Trainee on Nov 25, 2024",
                time: "6 minutes ago"
            },
            {
                title: "Your internship application has been successfully completed",
                time: "5 days ago"
            },
        ];

        // Update badge count
        notificationBadge.textContent = notifications.length;

        // Populate notification items dynamically
        const notificationList = notifications.map(
            notif => `
        <li class="notification-item px-3 py-2 position-relative">
            <p class="fw-bold mb-1">${notif.title}</p>
            <small class="text-muted d-block mb-1">${notif.time}</small>
            <hr class="dropdown-divider">
        </li>`
        ).join("");

        notificationDropdown.innerHTML = `
        <li class="dropdown-header fw-bold py-2">Notifications</li>
        <li><hr class="dropdown-divider"></li>
        ${notificationList}
    `;
    });

    // Pagination Variables
    let currentPage = 1; // Current page number
    let rowsPerPage = 6; // Number of rows per page
    let fullDataset = []; // Full dataset to track all rows

    document.getElementById('upload').addEventListener('change', handleFile);

    // File Handler
    function handleFile(event) {
        const file = event.target.files[0];
        const reader = new FileReader();

        reader.onload = (e) => {
            const data = new Uint8Array(e.target.result);
            const workbook = XLSX.read(data, {
                type: 'array'
            });

            const sheetName = workbook.SheetNames[0];
            const sheet = workbook.Sheets[sheetName];

            // Convert the sheet to JSON and store globally
            fullDataset = XLSX.utils.sheet_to_json(sheet, {
                defval: ""
            });

            currentPage = 1; // Reset to the first page
            populateTable(); // Populate table with the dataset
        };

        reader.readAsArrayBuffer(file);
    }

    // Populate Table for Current Page
    function populateTable() {
        const tableBody = document.getElementById('mytable').querySelector('tbody');
        tableBody.innerHTML = ''; // Clear existing rows

        const totalPages = Math.ceil(fullDataset.length / rowsPerPage); // Total pages
        const startIndex = (currentPage - 1) * rowsPerPage; // Start index for the current page
        const endIndex = Math.min(startIndex + rowsPerPage, fullDataset.length); // End index for the current page
        const displayedData = fullDataset.slice(startIndex, endIndex); // Slice the dataset for the current page

        displayedData.forEach(row => {
            const tr = document.createElement('tr');
            const formattedDate = row.Date ? convertExcelDate(row.Date) : "Invalid Date";
            const dateObject = new Date(formattedDate); // Convert to Date object
            const isWeekend = dateObject.getDay() === 0 || dateObject.getDay() === 6; // Check if Saturday/Sunday
            const isHoliday = row.Holiday && row.Holiday.toLowerCase() === 'yes'; // Check if the row is marked as a holiday

            const disableRow = isWeekend || isHoliday;

            tr.innerHTML = `
            <td><input type="checkbox" ${disableRow ? 'disabled' : ''} /></td>
            <td>${formattedDate}</td>
            <td><input class="time-input" type="time" value="${row['Time In'] || ''}" ${disableRow ? 'disabled' : ''} /></td>
            <td><input class="time-input" type="time" value="${row['Time Out'] || ''}" ${disableRow ? 'disabled' : ''} /></td>
            <td><input type="text" value="${row.Description || ''}" class="form-control form-control-sm" ${disableRow ? 'disabled' : ''} /></td>
            <td>${row['Site Name'] || 'Office'}</td>
        `;
            tableBody.appendChild(tr);
        });

        updateFooter(totalPages); // Update pagination controls
    }

    function updateFooter(totalPages) {
        const paginationButtons = document.getElementById('paginationButtons');
        paginationButtons.innerHTML = ''; // Clear existing buttons

        const maxVisibleButtons = 5; // Max buttons visible before/after ellipsis
        const halfVisible = Math.floor(maxVisibleButtons / 2);

        // Add "Previous" button
        const previousButton = document.createElement('button');
        previousButton.textContent = 'Previous';
        previousButton.className = 'btn btn-light';
        previousButton.disabled = currentPage === 1;
        previousButton.onclick = goToPreviousPage;
        paginationButtons.appendChild(previousButton);

        // Add the first page
        if (currentPage > maxVisibleButtons) {
            const firstButton = document.createElement('button');
            firstButton.textContent = '1';
            firstButton.className = currentPage === 1 ? 'btn btn-primary' : 'btn btn-light';
            firstButton.onclick = () => goToPage(1);
            paginationButtons.appendChild(firstButton);

            // Add ellipsis if not immediately following the first button
            if (currentPage > maxVisibleButtons + 1) {
                const ellipsis = document.createElement('span');
                ellipsis.textContent = '...';
                ellipsis.className = 'btn btn-light disabled';
                paginationButtons.appendChild(ellipsis);
            }
        }

        // Calculate visible range of buttons
        const startPage = Math.max(1, currentPage - halfVisible);
        const endPage = Math.min(totalPages, startPage + maxVisibleButtons - 1);

        // Adjust start and end to maintain range
        if (endPage - startPage + 1 < maxVisibleButtons) {
            const adjustedStart = Math.max(1, endPage - maxVisibleButtons + 1);
            startPage = Math.min(startPage, adjustedStart);
        }

        // Add visible page buttons
        for (let i = startPage; i <= endPage; i++) {
            const button = document.createElement('button');
            button.textContent = i;
            button.className = i === currentPage ? 'btn btn-primary' : 'btn btn-light';
            button.onclick = () => goToPage(i);
            paginationButtons.appendChild(button);
        }

        // Add the last page
        if (currentPage < totalPages - maxVisibleButtons) {
            // Add ellipsis if not immediately preceding the last button
            if (currentPage < totalPages - maxVisibleButtons) {
                const ellipsis = document.createElement('span');
                ellipsis.textContent = '...';
                ellipsis.className = 'btn btn-light disabled';
                paginationButtons.appendChild(ellipsis);
            }

            const lastButton = document.createElement('button');
            lastButton.textContent = totalPages;
            lastButton.className = currentPage === totalPages ? 'btn btn-primary' : 'btn btn-light';
            lastButton.onclick = () => goToPage(totalPages);
            paginationButtons.appendChild(lastButton);
        }

        // Add "Next" button
        const nextButton = document.createElement('button');
        nextButton.textContent = 'Next';
        nextButton.className = 'btn btn-light';
        nextButton.disabled = currentPage === totalPages;
        nextButton.onclick = goToNextPage;
        paginationButtons.appendChild(nextButton);
    }

    // Next Page Function
    function goToNextPage() {
        const totalPages = Math.ceil(fullDataset.length / rowsPerPage);

        if (currentPage < totalPages) {
            currentPage++;
            populateTable(); // Refresh table with the new page
        }

        console.log(`Current Page: ${currentPage}, Total Pages: ${totalPages}`);
    }

    // Previous Page Function
    function goToPreviousPage() {
        if (currentPage > 1) {
            currentPage--;
            populateTable(); // Refresh table with the previous page
        }

        console.log(`Current Page: ${currentPage}`);
    }

    // Go to Specific Page Function
    function goToPage(pageNumber) {
        currentPage = pageNumber;
        populateTable(); // Refresh table for the selected page
    }

    // Convert Excel Date to Readable Format
    function convertExcelDate(value) {
        if (!isNaN(value)) {
            const date = new Date((value - 25569) * 86400 * 1000); // Convert Excel date
            return formatDate(date);
        }
        return value;
    }

    // Format Date as "1st Jan 2024"
    function formatDate(date) {
        const day = date.getDate();
        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const suffix = getDaySuffix(day);
        return `${day}${suffix} ${monthNames[date.getMonth()]} ${date.getFullYear()}`;
    }

    // Get Day Suffix
    function getDaySuffix(day) {
        if (day >= 11 && day <= 13) return 'th';
        switch (day % 10) {
            case 1:
                return 'st';
            case 2:
                return 'nd';
            case 3:
                return 'rd';
            default:
                return 'th';
        }
    }
</script> -->