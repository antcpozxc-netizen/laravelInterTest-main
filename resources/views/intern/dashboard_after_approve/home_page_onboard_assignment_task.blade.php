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


    td#starttime span,
    td#endtime span {
        padding-right: 9px;
        padding-left: 9px;
        padding-top: 3px;
        padding-bottom: 3px;
        width: 40px;
        background-color: #474BC2;
        color: white;
        text-align: center;
        border-radius: 4px;
    }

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

    .options-box {
        position: absolute;
        top: 0;
        right: 24px;
        transform: translateY(20%);
        /* หรือเท่ากับความกว้างของปุ่มจุดสามจุด */
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 8px 0;
        z-index: 100;
        min-width: 160px;
        display: none;
    }

    .options-box ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .options-box ul li {
        padding: 5px 10px;
        cursor: pointer;
        white-space: nowrap;
    }

    .options-box ul li:hover {
        background-color: #f0f0f0;
    }

    /* Style for time input */
    /* input[type="time"] {
  background-color: #474BC2;
  color: white;
  border: none;
  text-align: center;
  padding: 5px;
  border-radius: 4px;
  width: 80px;
} */

    /* Remove default clock icon in time input */
    /* input[type="time"]::-webkit-calendar-picker-indicator {
        display: none;
    } */

    /* Dropdown styles for status */
    /* Remove default dropdown arrow */
    select.form-select {
        appearance: none;
        /* Standard */
        -webkit-appearance: none;
        /* Safari and Chrome */
        -moz-appearance: none;
        /* Firefox */
        background: none;
        border: none;
        width: 100%;
        font-size: 14px;
        text-align: center;
        outline: none;
        cursor: pointer;
    }

    /* Wrapper for custom status styling */
    .select-container {
        display: inline-block;
        width: 120px;
        padding: 5px;
        border-radius: 4px;
        text-align: center;
        font-size: 14px;
    }

    .select-container[data-value="Not Started"] {
        background-color: #FFB9B9;
        color: #980C0C;
    }

    .select-container[data-value="Pending"] {
        background-color: #FFF06878;
        color: #B2A211;
    }

    .select-container[data-value="Completed"] {
        background-color: #74DE6080;
        color: #359C22;
    }

    /* File upload styling */
    label.upload-files {
        display: flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        color: #474BC2;
    }

    label.upload-files i {
        font-size: 1rem;
    }

    .status-button {
        border: none;
        border-radius: 4px;
        padding: 5px 15px;
        color: white;
        cursor: pointer;
        font-size: 14px;
    }

    .status-button::before {
        content: '•';
        font-size: 18px;
        margin-right: 6px;
        line-height: 1;
    }

    .status-button.not-started {
        background-color: #ffb9b9;
        color: #980c0c;
    }

    .status-button.pending {
        background-color: #fff06878;
        color: #b2a211;
    }

    .status-button.completed {
        background-color: #74de6080;
        color: #359c22;
    }

    /* Ensure no other CSS rules override these styles */


    /* Ensure no other CSS rules override these styles */



    /* Dropdown Card for Status */
    .status-dropdown {
        position: absolute;
        display: none;
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 10px;
        z-index: 10;
    }

    /* .status-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        background: white;
        border: 1px solid #ccc;
        z-index: 1000;
        display: none;
    } */

    .status-dropdown button {
        margin: 5px 0;
        width: 100%;
        text-align: left;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 14px;
    }

    .status-dropdown button:hover {
        background-color: #f0f0f0;
    }

    /* Style for time input box */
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

    .time-button {
        background-color: #4c51bf;
        /* สีน้ำเงินเข้ม */
        color: white;
        border: none;
        padding: 6px 16px;
        border-radius: 4px;
        font-size: 14px;
        cursor: default !important;
    }

    td span {
        font-size: 16px !important;
    }

    input[type="time"].styled-time {
        background-color: #474BC2;
        color: #fff;
        border: none;
        border-radius: 4px;
        padding: 4px 8px;
        width: 100px;
        /* กว้างขึ้นพอให้เลขแสดงได้ */
        font-weight: bold;
        text-align: center;
        appearance: auto;
        /* คืนค่า default เพื่อให้ icon ปกติ */
    }

    /* แก้เฉพาะ icon picker */
    input[type="time"]::-webkit-calendar-picker-indicator {
        margin-left: 2px;
        /* ขยับ icon ออกซ้าย */
        filter: invert(1);
        opacity: 1;
    }

    .upload-files[disabled] {
        pointer-events: none;
        opacity: 0.6;
    }

    .task-title-input[readonly] {
        border: none;
        background-color: transparent;
        box-shadow: none;
        cursor: default;
        padding-left: 0;
    }


    .toolbar-icon.active {
        background-color: #E0E7FF;
        color: #4C51BF;
        border-radius: 4px;
        padding: 2px 4px;
    }

    #new-comment:focus {
        outline: none;
    }

    .submit-btn {
        padding: 8px 16px;
        border: 1px solid #ccc;
        border-radius: 6px;
        background-color: #fff;
        color: #333;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        transition: all 0.2s ease;
    }

    .submit-btn:hover {
        background-color: rgba(240, 240, 240, 0.9);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        cursor: pointer;
    }

    .like-btn i,
    .dislike-btn i {
        font-size: 16px;
        transition: color 0.2s ease;
    }

    .file-card {
        display: flex;
        align-items: center;
        background-color: #f5f7fc;
        padding: 6px 12px;
        border-radius: 8px;
        max-width: 320px;
        gap: 12px;
        /* box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05); */
        /* แนะนำเพิ่ม */
    }

    .file-icon {
        width: 48px;
        height: 48px;
        background-color: #ffffff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .file-info {
        display: flex;
        flex-direction: column;
    }

    .file-name {
        font-weight: 600;
        font-size: 16px;
    }

    .file-meta {
        font-size: 13px;
        color: #555;
        margin-top: 2px;
    }

    .approval-status {
        display: inline-flex;
        align-items: center;
        font-weight: 500;
        font-size: 14px;
    }

    .approval-status.pending {
        color: #d4a100;
        /* เหลือง */
    }

    .approval-status.pending::before {
        content: "↻";
        font-size: 16px;
        margin-right: 6px;
    }

    .approval-status.approved {
        color: #2e8b57;
        /* เขียว */
    }

    .approval-status.approved::before {
        content: "✔";
        font-size: 16px;
        margin-right: 6px;
    }

    .approval-status.rejected {
        color: #d32f2f;
        /* แดง */
    }

    .approval-status.rejected::before {
        content: "✖";
        font-size: 16px;
        margin-right: 6px;
    }

    .filter-option {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        font-size: 14px;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .filter-option:hover {
        background-color: #f5f5f5;
    }

    .filter-option input[type="radio"] {
        accent-color: #4f46e5;
        width: 16px;
        height: 16px;
    }

    .reply-box {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 8px 12px;
        background: white;
        max-width: 400px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        font-family: sans-serif;
    }

    .reply-input {
        width: 100%;
        border: none;
        resize: none;
        font-size: 14px;
        min-height: 25px;
        outline: none;
        padding: 6px 0;
        color: #333;
        background: transparent;
    }

    .reply-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 4px;
    }

    .reply-submit-btn {
        background-color: #4C51BF;
        color: white;
        font-size: 12px;
        padding: 4px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.2s ease;
        height: 28px;
    }

    .reply-submit-btn:hover {
        background-color: #3c409f;
    }

    .reply-button {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        background: none;
        color: #333;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 6px;
        transition: transform 0.2s ease;
    }

    .reply-button:hover {
        transform: translateY(-2px);
        /* ✅ ขยับขึ้น */
    }

    .reply-button i {
        font-size: 16px;
    }

    #task-details-panel {
        position: fixed;
        top: 0;
        right: -100%;
        width: 450px;
        height: 100vh;
        background: #fff;
        box-shadow: -4px 0 12px rgba(0, 0, 0, 0.1);
        z-index: 1050;
        transition: right 0.3s ease;
        overflow-y: auto;
        /* ✅ ตรงนี้สำคัญ */
    }

    .dropdown-menu {
        border-radius: 0.5rem;
        padding: 0.3rem 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        min-width: 150px;
    }

    .dropdown-item.active {
        background-color: #f1f3ff;
        font-weight: 500;
        color: #1a1a1a;
    }

    .custom-dropdown-btn {
        background-color: #fff;
        border: none;
        box-shadow: none;
        font-size: 0.95rem;
    }

    .custom-dropdown-btn:focus,
    .custom-dropdown-btn:active,
    .custom-dropdown-btn:focus-visible {
        outline: none;
        box-shadow: none;
    }

    .custom-dropdown-btn:hover {
        background-color: #f8f9fa;
    }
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
            <div class="card">
                <h3 class="fw-bold">ASSIGNMENTS TASK</h3>
                <p>Filling out Assingment or work records must be filled in and submitted after the end of daily work.</p>
            </div>

            <div id="search-card" class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">ASSIGNMENTS FOR INTERNSHIP</h5>

                    <div class="d-flex align-items-center gap-2">
                        <!-- Search Icon -->
                        <button id="original-search-btn" type="button"
                            style="background-color:#fff; color: #000; border: 1px solid black; border-radius:4px;
           height: 28px; padding: 0 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-search" style="font-size: 18px;"></i>
                        </button>

                        <!-- Hidden Search Input -->
                        <div id="search-container" style="position: absolute; bottom: 0; right:0; transform:translateY(100%); width: 350px; display: none; z-index: 10;">
                            <input id="search-input" type="text" class="form-control" placeholder="Search For Task/Day..." style="width: 100%; padding-right: 40px;">
                            <button id="search-btn_input" type="button" style="position: absolute; top: 50%; right: 0; transform: translateY(-50%); height:100%; background-color: #474BC2; border:none; border-radius: 0 4px 4px 0; cursor: pointer; padding: 5px;">
                                <i class="bi bi-search" style="color:#fff;"></i>
                            </button>
                        </div>

                        <!-- Date Picker -->
                        <div id="datepicker_btn" class="d-inline-flex align-items-center position-relative"
                            style="background-color:#fff; border:1px solid #000; color:#000; padding: 4px 32px 4px 8px; border-radius: 4px; cursor:pointer; font-weight: 500; font-size: 14px; min-width: 180px; width: fit-content;">

                            <!-- ปุ่มไอคอนซ้าย -->
                            <i class="bi bi-calendar-event me-2" style="font-size: 16px;"></i>

                            <!-- วันที่ -->
                            <span id="selected-date">{{ \Carbon\Carbon::parse($selectedDate)->format('d F Y') }}</span>

                            <!-- ไอคอนลูกศรขวา -->
                            <i class="bi bi-chevron-down"
                                style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); font-size: 12px;"></i>

                            <!-- อินพุตซ่อน -->
                            <input type="date"
                                id="date-picker"
                                value="{{ $selectedDate }}"
                                class="position-absolute w-100 h-100"
                                style="opacity: 0; top: 0; left: 0; z-index: 2; cursor: pointer;">
                        </div>

                        <div style="position: relative; display: inline-block;">
                            <!-- Filter Button -->
                            <button id="filter-btn" class="btn" style="background-color:#fff;border:1px solid #000;color:#000;">
                                <i class="bi bi-funnel"></i> Filters
                            </button>

                            <!-- Filter Dropdown -->
                            <div id="filter-dropdown" style="display: none; position: absolute; z-index: 1000; margin-top: 6px;
    background: #fff; border: 1px solid #ddd; border-radius: 4px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); min-width: 180px;">

                                <label class="filter-option">
                                    <input type="radio" name="filter-order" value="desc"> The newest
                                </label>
                                <div style="border-top: 1px solid #f0f0f0;"></div>
                                <label class="filter-option">
                                    <input type="radio" name="filter-order" value="asc"> The oldest
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 mt-5">
                <form action="{{ route('intern.assignments.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="due_date" value="{{ $selectedDate ?? today()->toDateString() }}">

                    <table id="mytable" class="table table-sm" style="border:1px solid #F3F5FC;border-radius:4px;">
                        <thead>
                            <tr>
                                <th style="padding-left: 6px;">Tasks/Day</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Status</th>
                                <th>Files</th>
                                <th class="opacity-0"></th>
                            </tr>
                        </thead>
                        <tbody id="task-body">
                            @foreach ($assignments as $i => $assignment)
                            <tr data-start="{{ \Carbon\Carbon::parse($assignment->start_time)->format('H:i') }}">
                                <td style="padding-left: 12px;">
                                    <input type="hidden" name="tasks[{{ $i }}][id]" value="{{ $assignment->id }}">
                                    <input type="text"
                                        name="tasks[{{ $i }}][title]"
                                        value="{{ $assignment->title }}"
                                        class="form-control border-0 p-0 bg-transparent task-title-input"
                                        readonly>
                                </td>

                                {{-- ✅ START TIME --}}
                                <td>
                                    <input type="time"
                                        name="tasks[{{ $i }}][start_time]"
                                        value="{{ \Carbon\Carbon::parse($assignment->start_time)->format('H:i') }}"
                                        class="form-control styled-time"
                                        readonly>
                                </td>

                                {{-- ✅ END TIME --}}
                                <td>
                                    <input type="time"
                                        name="tasks[{{ $i }}][end_time]"
                                        value="{{ \Carbon\Carbon::parse($assignment->end_time)->format('H:i') }}"
                                        class="form-control styled-time"
                                        readonly>
                                </td>

                                {{-- ✅ STATUS --}}
                                <td>
                                    <div class="status-container">
                                        <button type="button"
                                            class="status-button {{ strtolower(str_replace(' ', '-', $assignment->status)) }}"
                                            onclick="toggleStatusDropdown(this)"
                                            disabled>
                                            {{ $assignment->status }}
                                        </button>
                                        <div class="status-dropdown">
                                            <button type="button" class="status-button completed">Completed</button>
                                            <button type="button" class="status-button pending">Pending</button>
                                            <button type="button" class="status-button not-started">Not started</button>
                                        </div>
                                        {{-- ✅ Hidden status input --}}
                                        <input type="hidden" name="tasks[{{ $i }}][status]" value="{{ $assignment->status }}">
                                    </div>
                                </td>

                                {{-- ✅ FILE --}}
                                <td>
                                    {{-- ✅ แสดงชื่อไฟล์เดิม (พร้อม icon) เฉพาะตอนปกติ --}}
                                    @if ($assignment->file_path)
                                    <div class="static-file d-flex align-items-center gap-2">
                                        @php
                                        $ext = pathinfo($assignment->original_file_name, PATHINFO_EXTENSION);
                                        $icon = match(strtolower($ext)) {
                                        'pdf' => 'bi bi-file-earmark-pdf',
                                        'zip' => 'bi bi-file-earmark-zip',
                                        'doc', 'docx' => 'bi bi-file-earmark-word',
                                        'jpg', 'jpeg', 'png' => 'bi bi-file-earmark-image',
                                        default => 'bi bi-file-earmark'
                                        };
                                        @endphp
                                        <i class="{{ $icon }}" style="font-size: 18px;"></i>
                                        <span>{{ $assignment->original_file_name }}</span>
                                    </div>
                                    @else
                                    <span class="static-file">-</span>
                                    @endif

                                    {{-- ✅ ช่องอัปโหลดใหม่ (โชว์เฉพาะตอน Edit) --}}
                                    <label class="upload-files d-none mb-0 align-items-center gap-1">
                                        <i class="bi bi-upload" style="font-size: 16px;"></i>
                                        <span class="file-name">{{ $assignment->original_file_name ?? 'Upload Files' }}</span>
                                        <input type="file"
                                            name="tasks[{{ $i }}][file]"
                                            accept=".pdf,.docx,.jpg,.jpeg,.png,.zip"
                                            style="display: none;"
                                            onchange="updateFileName(this)">
                                    </label>
                                </td>

                                {{-- ✅ HIDDEN FILE INPUT --}}

                                {{-- ✅ OPTIONS --}}
                                <td style="position: relative;">
                                    <button type="button" class="btn p-0 options-btn">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>

                                    <div class="options-box">
                                        <ul>
                                            <li class="edit-option"><i class="bi bi-pen"></i> Edit</li>
                                            <li class="remove-option" onclick="submitDelete({{ $assignment->id }})">
                                                <i class="bi bi-trash"></i> Remove
                                            </li>
                                            <li class="task-details-option" onclick="openTaskDetails({{ $assignment->id }})">
                                                <i class="bi bi-journal-text"></i> Task details
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @endforeach

                            {{-- ✅ NEW TASK ROW --}}
                            <tr id="new-task-row">
                                <td colspan="6" style="padding: 12px 16px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <button type="button" id="add-task-btn"
                                            class="btn btn-link p-0 fw-bold"
                                            style="color:#474BC2; text-decoration: none; font-size: 14px;">
                                            + New task
                                        </button>

                                        <button type="submit" class="submit-btn">Submit</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </form>
                <form id="delete-form" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>

            {{-- ✅ ส่วน Panel Task Details --}}
            <div id="task-details-panel" style="position: fixed; top: 0; right: -100%; height: 100vh; width: 450px; background: #fff; box-shadow: -4px 0 12px rgba(0,0,0,0.1); z-index: 1050; transition: right 0.3s ease;">
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 id="task-title" class="fw-bold mb-0 text-uppercase">TASK TITLE</h4>
                        <button onclick="closeTaskDetails()" style="background: none; border: none; font-size: 20px;">×</button>
                    </div>

                    <div style="display: flex; gap: 80px;">
                        <div style="text-align: center;">
                            <p style="font-weight: bold; font-size: 18px;">START TIME</p>
                            <button class="time-button" id="task-start"></button>
                        </div>

                        <div style="text-align: center;">
                            <p style="font-weight: bold; font-size: 18px;">END TIME</p>
                            <button class="time-button" id="task-end"></button>
                        </div>
                    </div><br>

                    <div style="text-align: left;">
                        <p style="font-weight: bold; font-size: 18px; margin-bottom: 6px;">STATUS</p>
                        @php
                        $statusClass = strtolower(str_replace(' ', '-', $data['status'] ?? ''));
                        @endphp

                        <button class="status-button {{ $statusClass }}" id="task-status">
                            {{ $data['status'] ?? '-' }}
                        </button>
                    </div><br>

                    <div style="text-align: left;">
                        <p style="font-weight: bold; font-size: 18px;">FILES</p>
                        <div class="file-card" id="task-file">
                            <!-- จะแสดงข้อมูลจริงด้วย JavaScript -->
                        </div>
                    </div><br>

                    <div style="text-align: left;">
                        <p style="font-weight: bold; font-size: 18px;">APPROVAL</p>
                        <div class="approval-status" id="task-approval"></div>
                    </div>

                    <hr>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <!-- ซ้าย: ข้อความ "COMMENTS" และจำนวน -->
                        <div class="d-flex align-items-center">
                            <h6 class="fw-bold mb-0 text-uppercase me-2">Comments</h6>
                            <span id="comment-count" class="badge" style="background-color: #4C51BF; color: #FFFFFF;">0</span>
                        </div>

                        <!-- ขวา: Dropdown filter -->
                        <div class="dropdown">
                            <button class="btn btn-sm dropdown-toggle custom-dropdown-btn d-flex align-items-center gap-1 px-3 py-1 rounded"
                                type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-filter"></i>
                                <span id="selected-sort-label">Most recent</span>
                            </button>

                            <ul class="dropdown-menu" aria-labelledby="filterDropdown" id="filterDropdownMenu">
                                <li>
                                    <a class="dropdown-item d-flex justify-content-between align-items-center active" href="#" data-value="desc">
                                        Most recent <i class="bi bi-check-lg text-primary ms-2 d-none"></i>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex justify-content-between align-items-center" href="#" data-value="asc">
                                        Most oldest <i class="bi bi-check-lg text-primary ms-2 d-none"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- ✅ Comment Box with Toolbar and Emoji -->
                    <div class="card border p-3 bg-white" style="border-radius: 8px;">
                        <!-- ✅ Editable Comment Box -->
                        <div id="new-comment" contenteditable="true"
                            class="form-control border-0 px-2 py-1"
                            style="min-height: 40px; height: auto; resize: none; border-radius: 6px; line-height: 1.4;">
                        </div>

                        <!-- ✅ Placeholder -->
                        <span id="comment-placeholder"
                            style="
            position: absolute;
            top: 10px;
            left: 14px;
            color: #aaa;
            font-size: 14px;
            pointer-events: none;
            user-select: none;
            padding-top: 12px;
            padding-left: 10px;
        ">
                            Add comment...
                        </span>

                        <!-- ✅ Toolbar and Submit -->
                        <div class="d-flex justify-content-between align-items-center mt-2 px-1">
                            <div class="d-flex gap-2 align-items-center">
                                <i class="bold-btn bi bi-type-bold fs-6 toolbar-icon" title="Bold" style="cursor:pointer;"></i>
                                <i class="italic-btn bi bi-type-italic fs-6 toolbar-icon" title="Italic" style="cursor:pointer;"></i>
                                <i class="underline-btn bi bi-type-underline fs-6 toolbar-icon" title="Underline" style="cursor:pointer;"></i>
                                <span class="vr"></span>
                                <!-- <label style="cursor:pointer;" class="m-0">
                                    <i class="bi bi-paperclip fs-6" title="Attach File"></i>
                                    <input type="file" id="comment-file" style="display:none;">
                                </label> -->
                                <label style="cursor:pointer;" class="m-0">
                                    <i class="bi bi-image fs-6" title="Insert Image"></i>
                                    <input type="file" id="comment-image" accept="image/*" style="display:none;">
                                </label>
                                <i class="link-btn bi bi-link-45deg fs-6 toolbar-icon" title="Insert Link" style="cursor:pointer;"></i>
                                <i class="emoji-btn bi bi-emoji-smile fs-6 toolbar-icon" title="Insert Emoji" style="cursor:pointer;"></i>
                            </div>

                            <button id="submit-btn" type="button" style="
            background-color: #4C51BF;
            color: white;
            font-size: 11px;
            padding: 2px 10px;
            border: none;
            border-radius: 6px;
            line-height: 1.2;
            height: 26px;
            transition: background-color 0.2s ease;">
                                Submit
                            </button>
                        </div>

                        <div id="emoji-picker" style="display:none; position:absolute; z-index:1000; background:white; width:300px; max-height:250px; overflow-y:auto; border:1px solid #ccc; padding:10px; border-radius:8px;">
                            <input type="hidden" id="emoji-search" placeholder="ค้นหา emoji..." class="form-control form-control-sm mb-2">
                            <div id="emoji-categories"></div>
                        </div>
                    </div>

                    <br>
                    <div id="task-comments" style="max-height: 300px; overflow-y: auto;"></div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection


<script>
    function submitDelete(id) {
        if (confirm('คุณแน่ใจว่าต้องการลบรายการนี้?')) {
            const form = document.getElementById('delete-form');
            form.action = `/intern/assignments/${id}`; // URL ไปยัง Route ที่ใช้ลบ
            form.submit();
        }
    }
</script>


<!-- ✅ JavaScript สำหรับ date-picker -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const datePicker = document.getElementById("date-picker");
        const selectedDateText = document.getElementById("selected-date");
        const datePickerBtn = document.getElementById("datepicker_btn");

        // ✅ เมื่อกด div ให้ trigger input date
        datePickerBtn.addEventListener("click", function() {
            datePicker.showPicker?.(); // ✅ ใช้ showPicker() ถ้า browser รองรับ
            datePicker.focus(); // ✅ fallback
        });

        // ✅ เมื่อเลือกวันที่แล้วให้ redirect
        datePicker.addEventListener("change", function() {
            const selected = new Date(this.value);
            const options = {
                day: "numeric",
                month: "long",
                year: "numeric"
            };
            selectedDateText.textContent = selected.toLocaleDateString("en-GB", options);

            const url = new URL(window.location.href);
            url.searchParams.set("date", this.value);
            window.location.href = url.toString();
        });
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.querySelector("form");
        const table = document.getElementById("mytable");
        const addTaskBtn = document.getElementById("add-task-btn");

        // ✅ ลบแถวที่ไม่มี title ก่อน submit
        form.addEventListener("submit", function(e) {
            const rows = table.querySelectorAll("tbody tr:not(#new-task-row)");
            rows.forEach(row => {
                const titleInput = row.querySelector('input[name^="tasks"][name$="[title]"]');
                if (titleInput && !titleInput.value.trim()) {
                    row.remove(); // ลบ row เปล่า
                }
            });

            // ✅ Logging
            console.log("====== FORM SUBMIT DEBUG ======");
            const data = new FormData(form);
            for (let pair of data.entries()) {
                console.log(`${pair[0]} → ${pair[1]}`);
            }
            console.log("===============================");
        });

        // ✅ เพิ่มแถวใหม่เมื่อคลิก "+ New task"
        addTaskBtn.addEventListener("click", function(e) {
            e.preventDefault();
            const index = document.querySelectorAll('input[name^="tasks"][name$="[title]"]').length;

            const row = document.createElement("tr");
            row.innerHTML = `
            <td><input type="text" class="form-control" name="tasks[${index}][title]" placeholder="Type task..."></td>
            <td><input type="time" name="tasks[${index}][start_time]" class="form-control time-input styled-time" value="00:00"></td>
            <td><input type="time" name="tasks[${index}][end_time]" class="form-control time-input styled-time" value="00:00"></td>
            <td>
                <div class="status-container position-relative">
                    <button type="button" class="status-button not-started" onclick="toggleStatusDropdown(this)">Not started</button>
                    <div class="status-dropdown">
                        <button type="button" class="status-button completed">Completed</button>
                        <button type="button" class="status-button pending">Pending</button>
                        <button type="button" class="status-button not-started">Not started</button>
                    </div>
                    <input type="hidden" name="tasks[${index}][status]" value="Not started">
                </div>
            </td>
            <td>
                <label class="upload-files mb-0 align-items-center gap-1">
                    <i class="bi bi-upload" style="font-size: 16px;"></i>
                    <span class="file-name">Upload Files</span>
                    <input type="file" name="tasks[${index}][file]" accept=".pdf,.docx,.jpg,.jpeg,.png,.zip" style="display: none;" onchange="updateFileName(this)">
                </label>
            </td>
            <td style="position: relative;">
                <button type="button" class="btn p-0 options-btn">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <div class="options-box">
                    <ul>
                        <li class="edit-option"><i class="bi bi-pen"></i> Edit</li>
                        <li class="remove-option"><i class="bi bi-trash"></i> Remove</li>
                    </ul>
                </div>
            </td>
        `;
            table.querySelector("tbody").insertBefore(row, document.getElementById("new-task-row"));
            attachTimeInputListeners();
            bindStatusDropdownEvents(row);
        });

        // ✅ ปุ่ม edit / remove / toggle menu
        table.addEventListener("click", function(event) {
            const target = event.target;

            if (target.closest(".options-btn")) {
                const optionsBox = target.closest("td").querySelector(".options-box");
                document.querySelectorAll(".options-box").forEach((box) => {
                    if (box !== optionsBox) box.style.display = "none";
                });
                optionsBox.style.display = optionsBox.style.display === "block" ? "none" : "block";
                event.stopPropagation();
            }

            if (target.closest(".remove-option")) {
                const row = target.closest("tr");
                if (row) row.remove();
            }

            if (target.closest(".edit-option")) {
                const row = target.closest("tr");
                row.classList.add("editable");
                row.querySelectorAll("input").forEach(input => {
                    input.removeAttribute("readonly");
                    input.removeAttribute("disabled");
                });
                row.querySelectorAll(".task-title-input").forEach(input => {
                    input.classList.remove("border-0", "bg-transparent", "p-0");
                });
                row.querySelectorAll(".status-button").forEach(btn => {
                    btn.disabled = false;
                    btn.onclick = function(e) {
                        toggleStatusDropdown(this);
                        e.stopPropagation();
                    };
                });
                bindStatusDropdownEvents(row);
                row.querySelectorAll(".upload-files").forEach(el => el.classList.remove("d-none"));
                row.querySelectorAll(".static-file").forEach(el => el.classList.add("d-none"));
            }
        });

        document.addEventListener("click", () => {
            document.querySelectorAll(".options-box").forEach((box) => (box.style.display = "none"));
            document.querySelectorAll(".status-dropdown").forEach((drop) => (drop.style.display = "none"));
        });

        attachTimeInputListeners();
    });

    function bindStatusDropdownEvents(row) {
        const dropdownButtons = row.querySelectorAll(".status-dropdown .status-button");
        dropdownButtons.forEach(button => {
            button.onclick = function() {
                const statusText = this.textContent.trim();
                const container = this.closest(".status-container");
                const mainButton = container.querySelector(".status-button");
                const hiddenInput = container.querySelector("input[type='hidden']");
                mainButton.textContent = statusText;
                mainButton.className = `status-button ${statusText.toLowerCase().replace(/ /g, '-')}`;
                hiddenInput.value = statusText;
                container.querySelector(".status-dropdown").style.display = "none";
            };
        });
    }

    function toggleStatusDropdown(button) {
        const dropdown = button.nextElementSibling;
        document.querySelectorAll(".status-dropdown").forEach((drop) => {
            if (drop !== dropdown) drop.style.display = "none";
        });
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
        event.stopPropagation();
    }

    function updateFileName(inputElement) {
        const label = inputElement.closest('label');
        const existingName = label.querySelector('a, span');
        if (inputElement.files.length > 0 && existingName) {
            existingName.textContent = inputElement.files[0].name;
        }
    }

    function attachTimeInputListeners() {
        document.querySelectorAll(".time-input").forEach((input) => {
            if (input.dataset.listenerAdded) return;
            input.dataset.listenerAdded = true;
            input.addEventListener("blur", function() {
                const formattedTime = convertTo24HourFormat(this.value);
                if (formattedTime) {
                    this.value = formattedTime;
                    this.classList.add("success");
                    this.classList.remove("error");
                } else if (this.value.trim() !== "") {
                    this.classList.add("error");
                    this.classList.remove("success");
                } else {
                    this.classList.remove("success", "error");
                }
            });
        });
    }

    function convertTo24HourFormat(timeString) {
        timeString = timeString.trim().toLowerCase();
        const match = timeString.match(/^(\d{1,2}):?(\d{2})?\s*([ap]m)?$/);
        if (match) {
            let hours = parseInt(match[1], 10);
            let minutes = match[2] ? parseInt(match[2], 10) : 0;
            const period = match[3];
            if (period === "pm" && hours < 12) hours += 12;
            if (period === "am" && hours === 12) hours = 0;
            if (hours <= 23 && minutes <= 59) {
                return `${hours.toString().padStart(2, "0")}:${minutes.toString().padStart(2, "0")}`;
            }
        }
        return null;
    }
</script>


<!-- ✅ JavaScript สำหรับ Search Bar -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById('search-input');
        const searchToggleBtn = document.getElementById('original-search-btn');
        const searchContainer = document.getElementById('search-container');

        if (!searchInput || !searchToggleBtn || !searchContainer) return;

        // Toggle search input visibility
        searchToggleBtn.addEventListener('click', function(e) {
            const isHidden = searchContainer.style.display === 'none' || searchContainer.style.display === '';
            searchContainer.style.display = isHidden ? 'block' : 'none';
            if (isHidden) searchInput.focus();
            e.stopPropagation(); // ป้องกันคลิกทะลุ
        });

        // ✅ ปิดกล่องค้นหาเมื่อคลิกภายนอก
        document.addEventListener('click', function(e) {
            if (!searchContainer.contains(e.target) && !searchToggleBtn.contains(e.target)) {
                searchContainer.style.display = 'none';
            }
        });

        // Filter table rows by title
        searchInput.addEventListener('input', function() {
            const searchValue = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll("#mytable tbody tr:not(#new-task-row)");

            rows.forEach(row => {
                const titleInput = row.querySelector('input[name^="tasks"][name$="[title]"]');
                const titleText = titleInput?.value?.toLowerCase().trim() || "";
                row.style.display = titleText.includes(searchValue) ? "" : "none";
            });
        });
    });
</script>


<!-- ✅ JavaScript สำหรับ Filter Dropdown -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        console.log("✅ Filter JS loaded");

        const filterBtn = document.getElementById("filter-btn");
        const filterDropdown = document.getElementById("filter-dropdown");

        // ✅ กำหนด default radio checked (The oldest)
        const defaultRadio = document.querySelector('input[name="filter-order"][value="asc"]');
        if (defaultRadio) defaultRadio.checked = true;

        if (!filterBtn || !filterDropdown) return;

        // ✅ toggle filter dropdown
        filterBtn.addEventListener("click", (e) => {
            e.stopPropagation(); // ไม่ให้หลุดไป document
            const isVisible = filterDropdown.style.display === "block";
            filterDropdown.style.display = isVisible ? "none" : "block";
        });

        // ✅ ป้องกัน dropdown ปิดเมื่อคลิกข้างใน
        filterDropdown.addEventListener("click", (e) => {
            e.stopPropagation();
        });

        // ✅ ปิด dropdown เมื่อคลิกข้างนอก
        document.addEventListener("click", () => {
            filterDropdown.style.display = "none";
        });

        // ✅ radio selector (asc/desc)
        document.querySelectorAll('input[name="filter-order"]').forEach(radio => {
            radio.addEventListener("change", function() {
                sortTableByStartTime(this.value);
            });
        });

        // ✅ Sort by start_time
        window.sortTableByStartTime = function(order = 'asc') {
            const tbody = document.getElementById("task-body");
            const rows = Array.from(tbody.querySelectorAll("tr"))
                .filter(row => row.id !== "new-task-row");

            rows.sort((a, b) => {
                const timeA = new Date('1970-01-01T' + a.dataset.start);
                const timeB = new Date('1970-01-01T' + b.dataset.start);
                return order === 'asc' ? timeA - timeB : timeB - timeA;
            });

            const newTaskRow = document.getElementById("new-task-row");
            rows.forEach(row => {
                tbody.insertBefore(row, newTaskRow);
            });
        };

        // ✅ Run default sort on load
        sortTableByStartTime('asc');
    });
</script>


<script>
    let CURRENT_TASK_ID = null;
    let CURRENT_SORT_ORDER = 'desc';

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('#filterDropdownMenu .dropdown-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();

                const sort = this.getAttribute('data-value');
                CURRENT_SORT_ORDER = sort;

                // อัปเดต label บนปุ่ม
                document.getElementById('selected-sort-label').textContent = this.textContent.trim();

                // ลบ active/✓ จากทุกอัน
                document.querySelectorAll('#filterDropdownMenu .dropdown-item').forEach(i => {
                    i.classList.remove('active');
                    i.querySelector('i')?.classList.add('d-none');
                });

                // เพิ่ม active และ ✓
                this.classList.add('active');
                this.querySelector('i')?.classList.remove('d-none');

                // เรียกโหลดคอมเมนต์ใหม่
                if (CURRENT_TASK_ID) openTaskDetails(CURRENT_TASK_ID);
            });
        });
    });


    function openTaskDetails(id) {
        CURRENT_TASK_ID = id;

        fetch("{{ route('intern.assignment.details', ':id') }}".replace(':id', id) + `?sort=${CURRENT_SORT_ORDER}`)
            .then(res => {
                if (!res.ok) throw new Error('Failed to load assignment');
                return res.json();
            })
            .then(data => {
                const formatTime = (timeStr) => {
                    const [hour, minute] = timeStr.split(':');
                    return `${hour.padStart(2, '0')}:${minute}`;
                };

                if (document.getElementById("task-title"))
                    document.getElementById("task-title").innerText = data.title;

                if (document.getElementById("task-start"))
                    document.getElementById("task-start").innerText = formatTime(data.start_time);

                if (document.getElementById("task-end"))
                    document.getElementById("task-end").innerText = formatTime(data.end_time);

                if (document.getElementById("comment-count")) {
                    document.getElementById("comment-count").textContent = data.comment_count;
                }

                const statusEl = document.getElementById("task-status");
                if (statusEl) {
                    const rawStatus = data.status || '';
                    const statusClass = rawStatus.trim().toLowerCase().replace(/\s+/g, '-');

                    statusEl.innerText = rawStatus;
                    statusEl.classList.remove('completed', 'pending', 'not-started');
                    statusEl.classList.add(statusClass);
                }

                const approvalEl = document.getElementById("task-approval");
                if (approvalEl) {
                    const rawApproval = (data.approval || '').trim();
                    const approvalClass = rawApproval.toLowerCase();

                    approvalEl.textContent = rawApproval;
                    approvalEl.classList.remove('pending', 'approved', 'rejected');
                    approvalEl.classList.add(approvalClass);
                }


                if (document.getElementById("task-file")) {
                    const filePath = data.file_path;
                    const fileName = data.original_file_name || 'Unknown';
                    const fileExt = fileName.split('.').pop().toLowerCase();
                    const fileSize = data.file_size || ''; // ✅ สมมุติ backend ส่งขนาดมา เช่น "1.8 MB"

                    const iconClass = {
                        pdf: 'bi bi-file-earmark-pdf',
                        zip: 'bi bi-file-earmark-zip',
                        doc: 'bi bi-file-earmark-word',
                        docx: 'bi bi-file-earmark-word',
                        jpg: 'bi bi-file-earmark-image',
                        jpeg: 'bi bi-file-earmark-image',
                        png: 'bi bi-file-earmark-image'
                    } [fileExt] || 'bi bi-file-earmark';

                    const fileCard = filePath ? `
        <div class="file-card">
            <div class="file-icon">
                <i class="${iconClass}" style="font-size: 24px; color: #4c4a7a;"></i>
            </div>
            <div class="file-info">
                <div class="file-name">
                    <a href="/storage/${encodeURIComponent(filePath)}" target="_blank" style="text-decoration: none; color: inherit;">
                        ${fileName}
                    </a>
                </div>
                <div class="file-meta">
  ${fileExt.toUpperCase()}
  <span style="margin: 0 8px;">·</span>
  ${fileSize}
</div>
            </div>
        </div>
    ` : '-';

                    document.getElementById("task-file").innerHTML = fileCard;
                }

                // แสดงคอมเมนต์ + replies
                const commentBox = document.getElementById("task-comments");
                if (commentBox) {
                    commentBox.innerHTML = data.comments.map(c => `
                        <div class="d-flex mb-3">
                            <img src="${c.avatar}" alt="avatar"
                                style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;" class="me-2">
                            <div>
                                <strong>${c.user}</strong> <small class="text-muted">${c.created_at}</small>
                                <div class="mb-1" style="white-space: pre-wrap;">${c.comment}</div>

                                <div class="d-flex align-items-center gap-3">
                                    <button class="btn p-0 like-btn" onclick="toggleLike(${c.id}, this)">
                                        <i class="bi ${c.liked_by_user ? 'bi-heart-fill text-danger' : 'bi-heart'} me-1"></i>
                                        <span>${c.likes}</span>
                                    </button>
                                    <button class="btn p-0 dislike-btn" onclick="toggleDislike(${c.id}, this)">
                                        <i class="bi ${c.disliked_by_user ? 'bi-heartbreak-fill text-secondary' : 'bi-heartbreak'} me-1"></i>
                                        <span>${c.dislikes}</span>
                                    </button>
                                    <button class="reply-button" onclick="toggleReplyInput(${c.id})">
                                        <i class="bi bi-chat-dots"></i>
                                        <span>Reply</span>
                                    </button>
                                </div>

                                <div id="reply-box-${c.id}" class="mt-2 d-none reply-box-container" data-reply-id="${c.id}">
                                    <div class="reply-box">
                                        <textarea id="reply-text-${c.id}" class="reply-input" placeholder="Add reply..."></textarea>
                                        <div class="reply-actions">
                                            <button class="reply-submit-btn" onclick="submitReply(${c.id})">Submit</button>
                                        </div>
                                    </div>
                                </div>

                                ${c.replies.map(r => `
    <div class="ms-4 mt-3 d-flex">
        <img src="${r.avatar}" alt="avatar"
            style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;" class="me-2">
        <div>
            <strong>${r.user}</strong> <small class="text-muted">${r.created_at}</small>
            <div class="mb-0" style="white-space: pre-wrap;">${r.comment}</div>

            <div class="d-flex align-items-center gap-3 mt-1">
                <button class="btn p-0 like-btn" onclick="toggleLike(${r.id}, this)">
                    <i class="bi ${r.liked_by_user ? 'bi-heart-fill text-danger' : 'bi-heart'} me-1"></i>
                    <span>${r.likes}</span>
                </button>
                <button class="btn p-0 dislike-btn" onclick="toggleDislike(${r.id}, this)">
                    <i class="bi ${r.disliked_by_user ? 'bi-heartbreak-fill text-secondary' : 'bi-heartbreak'} me-1"></i>
                    <span>${r.dislikes}</span>
                </button>
            </div>
        </div>
    </div>
`).join('')}

                            </div>
                        </div>
                    `).join('');
                }

                const panel = document.getElementById("task-details-panel");
                if (panel) panel.style.right = "0";
            })
            .catch(err => {
                console.error("❌ openTaskDetails error:", err);
                alert("ไม่สามารถโหลดข้อมูลงานได้ กรุณาลองใหม่หรือล็อกอินอีกครั้ง");
            });
    }

    function closeTaskDetails() {
        const panel = document.getElementById("task-details-panel");
        if (panel) panel.style.right = "-100%";
    }


    function toggleReplyInput(commentId) {
        const box = document.getElementById(`reply-box-${commentId}`);
        if (box) box.classList.toggle('d-none');
    }

    function submitReply(parentId) {
        event?.preventDefault?.();
        const input = document.getElementById(`reply-text-${parentId}`);
        const comment = input?.value.trim(); // ✅ ใช้ .value แทน .innerHTML สำหรับ textarea
        if (!comment) return;

        fetch(`/intern/assignments/${CURRENT_TASK_ID}/comments`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                comment,
                parent_id: parentId
            })
        }).then(() => {
            input.value = ""; // ✅ เคลียร์ข้อความหลังส่ง
            openTaskDetails(CURRENT_TASK_ID); // ✅ โหลดใหม่เพื่ออัปเดต reply
        }).catch(err => {
            console.error("❌ submitReply error:", err);
            alert("เกิดข้อผิดพลาดในการส่ง reply กรุณาลองใหม่");
        });
    }

    document.addEventListener("click", function(e) {
        // ถ้าคลิกไม่อยู่ในกล่อง reply และไม่ใช่ปุ่ม reply
        document.querySelectorAll('.reply-box-container').forEach(box => {
            const replyId = box.getAttribute("data-reply-id");
            const replyBtn = document.querySelector(`[onclick="toggleReplyInput(${replyId})"]`);

            if (!box.contains(e.target) && !replyBtn.contains(e.target)) {
                box.classList.add('d-none');
            }
        });
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", () => {
        const editor = document.getElementById("new-comment");
        const placeholder = document.getElementById("comment-placeholder"); // ✅
        const emojiPicker = document.getElementById("emoji-picker");
        const emojiSearch = document.getElementById("emoji-search");
        const emojiCategories = document.getElementById("emoji-categories");

        const togglePlaceholder = () => {
            const isEmpty = editor.innerHTML.trim() === "" || editor.innerHTML === "<br>";
            placeholder.style.display = isEmpty ? "block" : "none";
        };
        // ✅ ตรวจการพิมพ์/เปลี่ยนค่า
        editor.addEventListener("input", togglePlaceholder);
        editor.addEventListener("focus", togglePlaceholder);
        editor.addEventListener("blur", togglePlaceholder);

        // ✅ ตรวจตอนโหลดครั้งแรก
        togglePlaceholder();

        let formatState = {
            bold: false,
            italic: false,
            underline: false
        };

        let savedSelection = null;

        function saveSelection() {
            const sel = window.getSelection();
            if (sel.rangeCount > 0) {
                const range = sel.getRangeAt(0);
                const container = range.commonAncestorContainer;
                if (editor.contains(container) || container === editor) {
                    savedSelection = range.cloneRange(); // ✅ clone ชัวร์ที่สุด
                }
            }
        }

        function restoreSelection() {
            const sel = window.getSelection();
            if (savedSelection) {
                sel.removeAllRanges();
                sel.addRange(savedSelection);
            }
        }

        function pasteHtmlAtCaret(html) {
            let sel = window.getSelection();
            if (sel.getRangeAt && sel.rangeCount) {
                let range = sel.getRangeAt(0);
                range.deleteContents();
                const el = document.createElement("div");
                el.innerHTML = html;
                const frag = document.createDocumentFragment();
                let node;
                while ((node = el.firstChild)) {
                    frag.appendChild(node);
                }
                range.insertNode(frag);
            }
        }

        function toggleFormat(command, el) {
            restoreSelection();
            formatState[command] = !formatState[command];
            el.classList.toggle('active', formatState[command]);
            document.execCommand(command, false, null);
            saveSelection();
        }

        // 👇 Format buttons
        document.querySelectorAll(".bold-btn").forEach(btn => {
            btn.addEventListener("click", function() {
                toggleFormat("bold", this);
            });
        });
        document.querySelectorAll(".italic-btn").forEach(btn => {
            btn.addEventListener("click", function() {
                toggleFormat("italic", this);
            });
        });
        document.querySelectorAll(".underline-btn").forEach(btn => {
            btn.addEventListener("click", function() {
                toggleFormat("underline", this);
            });
        });

        document.querySelectorAll(".link-btn").forEach(btn => {
            btn.addEventListener("click", function() {
                restoreSelection();
                const url = prompt("Enter URL:");
                if (url) {
                    document.execCommand("createLink", false, url);
                    saveSelection();
                }
            });
        });

        document.getElementById("comment-image").addEventListener("change", function(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                restoreSelection(); // แทรกในตำแหน่ง caret
                const imgTag = `<img src="${e.target.result}" style="max-width:100%; border-radius: 4px;" />`;
                pasteHtmlAtCaret(imgTag);
                togglePlaceholder();
                saveSelection();
            };
            reader.readAsDataURL(file);
        });

        // 🧠 Caret position
        editor.addEventListener("mouseup", saveSelection);
        editor.addEventListener("keyup", saveSelection);

        // ✅ Emoji Data
        const emojiData = {
            "Faces": ['😀', '😃', '😄', '😁', '😆', '😅', '🤣', '😂', '🙂', '🙃', '😉', '😊', '😇', '🥰', '😍', '🤩', '😘', '😗', '😚', '😙', '😋', '😛', '😜', '🤪', '😝'],
            "Love": ['❤️', '🧡', '💛', '💚', '💙', '💜', '🖤', '🤍', '🤎', '💔', '💕', '💖', '💘', '💝', '💗'],
            "Animals": ['🐶', '🐱', '🐭', '🐹', '🐰', '🦊', '🐻', '🐼', '🐨', '🐯', '🦁'],
            "Food": ['🍎', '🍌', '🍉', '🍇', '🍓', '🍒', '🥝', '🍍', '🍔', '🍟', '🍕', '🌭', '🍿', '🥗'],
            "Activities": ['⚽', '🏀', '🏈', '⚾', '🎾', '🏐', '🏉', '🥏', '🎱', '🏓', '🥊', '🥋']
        };

        function renderEmojiList(data) {
            emojiCategories.innerHTML = "";
            for (const category in data) {
                const section = document.createElement("div");
                section.className = "emoji-section";
                section.innerHTML = `<h6>${category}</h6><div class="emoji-grid d-flex flex-wrap gap-2 mb-2"></div>`;
                data[category].forEach(e => {
                    const span = document.createElement("span");
                    span.textContent = e;
                    span.style.cursor = "pointer";
                    span.style.fontSize = "20px";
                    span.onclick = () => {
                        editor.focus();

                        if (!savedSelection) return;

                        const sel = window.getSelection();
                        sel.removeAllRanges();
                        sel.addRange(savedSelection); // ✅ คืนตำแหน่งเก่า

                        const range = sel.getRangeAt(0);
                        const textNode = document.createTextNode(e);
                        range.deleteContents();
                        range.insertNode(textNode);
                        togglePlaceholder();

                        // ✅ Move caret ต่อหลัง emoji
                        range.setStartAfter(textNode);
                        range.setEndAfter(textNode);
                        sel.removeAllRanges();
                        sel.addRange(range);

                        emojiPicker.style.display = "none";

                        saveSelection(); // ✅ บันทึกใหม่หลังแทรก
                    };
                    section.querySelector(".emoji-grid").appendChild(span);
                });
                emojiCategories.appendChild(section);
            }
        }

        emojiSearch.addEventListener("input", () => {
            const query = emojiSearch.value.trim();
            if (!query) return renderEmojiList(emojiData);
            const filtered = {};
            for (const category in emojiData) {
                const matches = emojiData[category].filter(e => e.includes(query));
                if (matches.length > 0) filtered[category] = matches;
            }
            renderEmojiList(filtered);
        });

        renderEmojiList(emojiData);

        document.querySelector(".emoji-btn").addEventListener("click", () => {
            saveSelection();
            console.log('savedSelection:', savedSelection);
            emojiPicker.style.display = emojiPicker.style.display === "none" ? "block" : "none";
        });

        // ✅ ปิด emoji picker เมื่อคลิกภายนอก
        document.addEventListener("click", (e) => {
            const picker = document.getElementById("emoji-picker");
            const button = document.querySelector(".emoji-btn");
            if (!picker.contains(e.target) && !button.contains(e.target)) {
                picker.style.display = "none";
            }
        });


    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const editor = document.getElementById("new-comment");
        const imageInput = document.getElementById("comment-image");
        const submitBtn = document.getElementById("submit-btn");

        // ✅ Preview รูปใน comment box แต่ยังไม่ upload
        imageInput.addEventListener("change", function() {
            const file = this.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement("img");
                img.src = e.target.result;
                img.style.maxWidth = "100%";
                img.style.borderRadius = "4px";
                img.style.margin = "10px 0";

            };
            reader.readAsDataURL(file);
        });

        // ✅ Upload จริงตอนกด Submit
        submitBtn?.addEventListener("click", (e) => {
            e.preventDefault();

            // ✅ ลบ base64 ออกก่อนสร้าง HTML จริง
            editor.querySelectorAll("img").forEach(img => {
                if (img.src.startsWith("data:image")) {
                    img.remove();
                }
            });

            const comment = editor.innerHTML.trim();
            const file = imageInput.files[0];

            if (!comment && !file) {
                alert("กรุณากรอกข้อความหรือเลือกรูปภาพ");
                return;
            }

            // ✅ ถ้าไม่มี <img> แล้ว ยังมีไฟล์ input → เคลียร์ input
            if (editor.querySelectorAll("img").length === 0) {
                imageInput.value = "";
            }

            const formData = new FormData();
            formData.append("comment", comment);
            if (file) formData.append("image", file);

            fetch(`/intern/assignments/${CURRENT_TASK_ID}/comments`, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                        "Accept": "application/json"
                    },
                    body: formData
                })
                .then(async res => {
                    const text = await res.text();
                    if (!res.ok) throw new Error("Upload failed: " + res.status);

                    const data = JSON.parse(text);
                    editor.innerHTML = "";
                    imageInput.value = "";
                    openTaskDetails(CURRENT_TASK_ID);
                })
                .catch(err => {
                    console.error("❌ Submit error:", err);
                    alert("อัปโหลดรูปไม่สำเร็จ: " + err.message);
                });
        });

    });
</script>

<script>
    function toggleLike(commentId, el) {
        fetch(`/intern/comments/${commentId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => res.json())
            .then(data => {
                const icon = el.querySelector('i');
                const count = el.querySelector('span');

                if (data.liked) {
                    icon.classList.remove('bi-heart');
                    icon.classList.add('bi-heart-fill', 'text-danger');
                } else {
                    icon.classList.remove('bi-heart-fill', 'text-danger');
                    icon.classList.add('bi-heart');
                }
                count.textContent = String(data.likes); // ✅ อัปเดต like ใหม่เสมอ

                // ✅ Reset Dislike icon + count
                const parent = el.closest('.d-flex');
                const dislikeBtn = parent.querySelector('.dislike-btn');
                if (dislikeBtn) {
                    const disIcon = dislikeBtn.querySelector('i');
                    const disCount = dislikeBtn.querySelector('span');

                    disIcon.classList.remove('bi-heartbreak-fill', 'text-secondary');
                    disIcon.classList.add('bi-heartbreak');
                    disCount.textContent = String(data.dislikes); // ✅ แก้ตรงนี้
                }
            })
            .catch(err => {
                console.error('Error toggling like:', err);
            });
    }


    function toggleDislike(commentId, el) {
        fetch(`/intern/comments/${commentId}/dislike`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => res.json())
            .then(data => {
                const icon = el.querySelector('i');
                const count = el.querySelector('span');

                if (data.disliked) {
                    icon.classList.remove('bi-heartbreak');
                    icon.classList.add('bi-heartbreak-fill', 'text-secondary');
                } else {
                    icon.classList.remove('bi-heartbreak-fill', 'text-secondary');
                    icon.classList.add('bi-heartbreak');
                }
                count.textContent = String(data.dislikes); // ✅ อัปเดตใหม่เสมอ

                // ✅ Reset Like icon + count
                const parent = el.closest('.d-flex');
                const likeBtn = parent.querySelector('.like-btn');
                if (likeBtn) {
                    const likeIcon = likeBtn.querySelector('i');
                    const likeCount = likeBtn.querySelector('span');

                    likeIcon.classList.remove('bi-heart-fill', 'text-danger');
                    likeIcon.classList.add('bi-heart');
                    likeCount.textContent = String(data.likes); // ✅ แก้ตรงนี้
                }
            })
            .catch(err => {
                console.error('Error toggling dislike:', err);
            });
    }
</script>

<script>
    const endTimeRaw = "10:00:00"; // ได้จาก backend หรือ API

    // แปลงเป็น HH:mm โดยตัดวินาทีออก
    function formatTime(timeStr) {
        const [hour, minute] = timeStr.split(':'); // ไม่ต้องเอาวินาที
        return `${hour.padStart(2, '0')}:${minute}`;
    }

    document.getElementById("task-end").innerText = formatTime(endTimeRaw);
</script>