@extends('layouts.dashboard_before_approve.internLayout')

@php
use Illuminate\Support\Str;

$fullName = $intern->first_name . ' ' . $intern->last_name;

$avatarUrl = $intern->avatar_url
? (Str::startsWith($intern->avatar_url, 'storage/')
? asset($intern->avatar_url)
: $intern->avatar_url)
: asset('assets/img/user_sample.png');
@endphp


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

    td {
        position: relative;
        /* Make the <td> relative so the options box aligns properly */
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

    .submit-btn:hover {
        background-color: rgba(240, 240, 240, 0.9);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        /* สีเข้มขึ้นเมื่อ hover */
    }

    .custom-submit-btn {
        background-color: #4c53d6;
        color: #fff;
        border: none;
        padding: 6px 20px;
        border-radius: 4px;
        font-size: 16px;
        cursor: pointer;
    }

    .custom-submit-btn:hover {
        background-color: #3b44c1;
    }

    .options-box {
        display: none;
        position: absolute;
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        padding: 10px;
        z-index: 10;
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

    /* ✅ ซ่อนปุ่มลูกศร (time picker icon) */
    input[type="time"]::-webkit-calendar-picker-indicator {
        opacity: 0;
        /* ซ่อนแบบยังคลิกได้ */
        cursor: pointer;
        /* เปลี่ยนเป็น pointer */
        width: 100%;
        height: 100%;
        position: absolute;
        left: 0;
        top: 0;
    }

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
    /* .time-input {
        background-color: #474BC2;
        color: white;
        border: none;
        text-align: center;
        padding: 5px;
        border-radius: 4px;
        width: 80px;
    } */

    /* Placeholder styling */


    .options-box {
        display: none;
        position: absolute;
        top: 30px;
        /* Adjust based on button position */
        right: 0;
        /* Align with the button */
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        /* padding: 10px; */
        z-index: 10;
    }

    .options-box ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .options-box ul li {
        padding: 5px 5px;
        cursor: pointer;
        white-space: nowrap;
    }

    .options-box ul li:hover {
        background-color: #f0f0f0;
    }

    label {
        font-size: 20px !important;
    }

    /* กล่อง picker */
    .litepicker {
        border-radius: 6px !important;
        max-width: 230px;
        font-size: 13px;
        box-shadow: 0px 6px 24px rgba(0, 0, 0, 0.1);
        font-family: 'Poppins', sans-serif;
        border: none;
        z-index: 9999 !important;
    }

    /* หัว calendar */
    .litepicker .container__months {
        padding: 6px 4px;
    }

    .litepicker .month-item {
        border-radius: 6px;
    }

    .litepicker .month-item .month-title,
    .litepicker .month-item .month-title span {
        font-size: 16px;
        font-weight: 800 !important;
        text-align: center;
    }


    /* วันในปฏิทิน */
    .litepicker .day-item {
        height: 30px;
        width: 20px;
        line-height: 20px;
        font-size: 13px;
    }

    /* วันที่เลือก (start, end, in-range) */
    .litepicker .day-item.is-start-date,
    .litepicker .day-item.is-end-date,
    .litepicker .day-item.in-range {
        background-color: #d6d4fb !important;
        color: black !important;
        border-radius: 6px !important;
    }

    /* ปุ่มลูกศรซ้ายขวา */
    .litepicker .button-previous-month,
    .litepicker .button-next-month {
        background-color: #e2e0fb;
        color: #222;
        border-radius: 6px;
        padding: 4px 8px;
        transition: background-color 0.2s;
    }

    .litepicker .button-previous-month:hover,
    .litepicker .button-next-month:hover {
        background-color: #c7c5f5;
    }

    /* ซ่อน select เดือน/ปี ที่ยังหลงเหลือ (ถ้ามี) */
    .litepicker .month-item select {
        display: none !important;
    }

    .calendar-container {
        background: #f3f5fc;
        border: 1px solid #d0d8e9;
        box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.2);
        border-radius: 10px;
        padding: 20px;
        width: 100%;
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .calendar-header .month-name {
        font-weight: bold;
        font-size: 18px;
        color: #323438;
    }

    .calendar-header .year-select {
        border: none;
        background: none;
        font-size: 16px;
        color: #323438;
        cursor: pointer;
        outline: none;
        font-weight: bold;
    }

    .calendar-header .nav-buttons {
        display: flex;
        gap: 10px;
        color: #000;
    }

    .calendar-header .nav-buttons button {
        background: none;
        border: none;
        font-size: 18px;
        font-weight: bold;
        color: #000;
        cursor: pointer;
    }

    .day-names {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        text-align: center;
        font-weight: bold;
        color: #888;
        margin-bottom: 10px;
    }

    .calendar-dates {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        text-align: center;
        gap: 5px;
    }

    .calendar-dates div {
        padding: 10px;
        border-radius: 5px;
        background-color: #f3f5fc;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .calendar-dates div:hover {
        background-color: #d6e2f9;
    }

    .calendar-dates div.selected {
        background-color: #d1d1f0;
        color: #000;
    }

    .calendar-dates div.in-range {
        background-color: #e4e4f7;
        /* Soft pastel purple */
        color: #000;
    }


    .date-buttons {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
    }

    .date-button {
        flex: 1;
        padding: 10px;
        margin: 0 5px;
        border: 1px solid #d0d8e9;
        border-radius: 5px;
        background-color: #ffffff;
        font-size: 14px;
        font-weight: bold;
        text-align: left;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .date-button.active {
        background-color: #d1d1f0;
        border: none;
    }

    .duration-box {
        display: flex;
        align-items: center;
        border: 1px solid #ccc;
        border-radius: 6px;
        background-color: #fff;
        margin: 16px 5px;
        height: 58px;
        width: 97%;
        max-width: 320px;
        /* ปรับตามที่เหมาะสม */
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }

    .duration-left-bar {
        width: 4px;
        height: 100%;
        background-color: rgb(127, 100, 245);
        /* สีน้ำเงิน */
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
    }

    .duration-content {
        padding: 8px 12px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }


    .time-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 0px 8px;
        border: 1px solid #ccc;
        border-radius: 8px;
        background-color: #fff;
        width: 160px;
        height: 45px;
        box-sizing: border-box;
        position: relative;
        flex: 1 1 auto;
    }

    .time-label {
        font-size: 14px;
        color: #333;
        white-space: nowrap;
    }

    /* ✅ ครอบ input ด้วย container เพื่อควบคุมตำแหน่ง */
    .time-wrapper {
        position: relative;
        width: 80px;
    }

    .time-input {
        background-color: #dcdcf8;
        border: none;
        border-radius: 6px;
        padding: 6px;
        font-size: 16px;
        font-weight: 500;
        color: #000;
        text-align: center;
        width: 100%;
        height: 30px;
        cursor: pointer;
    }

    /* ✅ Hover/Focus Effect */
    .time-input:focus {
        outline: none;
        background-color: #c7c7f0;
    }

    .time-input:hover {
        background-color: #c8c8f0;
    }

    /* ✅ ซ่อนไอคอน ⌄ แต่ให้ยังคลิกได้ */
    .time-input::-webkit-calendar-picker-indicator {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .time-badge {
        display: inline-block;
        background-color: #4c51bf;
        color: #fff;
        padding: 4px 0;
        min-width: 50px;
        height: 25px;
        line-height: 18px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        text-align: center;
    }

    td div {
        font-size: 15px;
    }

    .filter-option {
        padding: 6px 12px;
        display: block;
        cursor: pointer;
    }

    .filter-option input[type="radio"] {
        margin-right: 6px;
    }
</style>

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
                <h3 class="fw-bold">LEAVE</h3>
                <p>Leave must be submitted to the supervisor 15 days in advance. After notifying the supervisor, submit the leave form below.</p>
                <p>*Frequent absences and unannounced absences give effect to performance evaluations.</p>
            </div>
            <!-- Assignments for Internship Card -->
            <div id="search-card" class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <!-- Heading -->
                    <h5 class="fw-bold mb-0">LEAVE HISTORY</h5>

                    <!-- Action Buttons -->
                    <div class="d-flex align-items-center gap-2">
                        <!-- ✅ Wrapper with position: relative -->
                        <div>
                            <!-- Search Icon Button -->
                            <button id="original-search-btn" type="button"
                                style="background-color:#fff; color: #000; border: 1px solid black; border-radius:4px;
        height: 28px; padding: 0 10px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-search" style="font-size: 18px;"></i>
                            </button>

                            <!-- Hidden Search Input -->
                            <div id="search-container" style="position: absolute; top: calc(80%); right:0; width: 350px; display: none; z-index: 10;">
                                <input id="search-input" type="text" class="form-control"
                                    placeholder="Search For Leave Type/Reason..."
                                    style="width: 100%; padding-right: 40px;">

                                <button id="search-btn_input" type="button"
                                    style="position: absolute; top: 0; right: 0; height: 100%;
            background-color: #474BC2; border: none; border-radius: 0 4px 4px 0;
            cursor: pointer; padding: 5px;">
                                    <i class="bi bi-search" style="color: #fff;"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Date Range Picker Styled -->
                        <div id="datepicker-wrapper" class="d-inline-flex align-items-center"
                            style="background-color:#fff; border:1px solid #000; border-radius: 4px; padding: 4px 10px; min-width: 260px; cursor:pointer;">

                            <i class="bi bi-calendar-event me-2" style="font-size: 16px;"></i>

                            <input type="text" id="daterange-picker" class="form-control border-0 p-0"
                                placeholder="Select date range" readonly style="font-weight: 500; font-size: 14px; background-color: transparent; box-shadow: none; cursor: pointer;">

                            <i class="bi bi-chevron-down ms-auto" style="font-size: 12px;"></i>
                        </div>

                        <!-- Filter Dropdown -->
                        <div style="position: relative; display: inline-block;">
                            <button id="filter-btn" class="btn" style="background-color:#fff;border:1px solid #000;color:#000;">
                                <i class="bi bi-funnel"></i> Filters
                            </button>

                            <div id="filter-dropdown" style="display: none; position: absolute; z-index: 1000; margin-top: 6px;
        background: #fff; border: 1px solid #ddd; border-radius: 4px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); min-width: 140px;">

                                <label class="filter-option" style="display: flex; align-items: center; gap: 6px;">
                                    <input type="radio" name="filter-order" value="desc">
                                    <span style="font-size: 14px;">The newest</span>
                                </label>
                                <div style="border-top: 1px solid #f0f0f0;"></div>
                                <label class="filter-option" style="display: flex; align-items: center; gap: 6px;">
                                    <input type="radio" name="filter-order" value="asc">
                                    <span style="font-size: 14px;">The oldest</span>
                                </label>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
            <div class=" col-md-12 ">
                <table id="mytable" class="table table-sm " style="border:1px solid #F3F5FC;border-radius:4px;">
                    <thead style="height: 40px;">
                        <th style="padding-left: 20px; vertical-align: middle;">Leave Type</th>
                        <th style="vertical-align: middle;">Duration</th>
                        <th style="vertical-align: middle;">Start-End Date</th>
                        <th style="vertical-align: middle;">Start time</th>
                        <th style="vertical-align: middle;">End Time</th>
                        <th style="vertical-align: middle; padding-left: 12px;">Reason</th>
                        <th style="vertical-align: middle;">Approval</th>
                        <td class="opacity-0">
                        </td>
                    </thead>
                    <tbody id="leave-table">
                        @forelse ($leaves as $leave)
                        <tr data-id="{{ $leave->id }}" data-status="{{ $leave->status }}" data-date="{{ $leave->date_from }}">
                            <td style="padding-left: 20px;">{{ $leave->leave_type }}</td>
                            <td>{{ $leave->duration_days }} day{{ $leave->duration_days > 1 ? 's' : '' }}</td>
                            <td>{{ \Carbon\Carbon::parse($leave->date_from)->format('d M Y') }} - {{ \Carbon\Carbon::parse($leave->date_to)->format('d M Y') }}</td>
                            <td style="text-align: left; padding-left: 15px;">
                                @if ($leave->time_start)
                                <span class="time-badge">
                                    {{ \Carbon\Carbon::createFromFormat('H:i:s', $leave->time_start)->format('G:i') }}
                                </span>
                                @else
                                <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td style="text-align: left; padding-left: 15px;">
                                @if ($leave->time_end)
                                <span class="time-badge">
                                    {{ \Carbon\Carbon::createFromFormat('H:i:s', $leave->time_end)->format('G:i') }}
                                </span>
                                @else
                                <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td style="text-align: left;">
                                <div class="reason-container">
                                    <button class="btn btn-sm btn-link d-flex align-items-center reason-toggle" style="color: #3b5bdb;">
                                        <i class="bi bi-file-earmark me-1" style="font-size: 1rem;"></i>
                                        <span class="fw-bold">View Reason</span>
                                    </button>

                                    <div class="reason-text text-muted fw-semibold"
                                        style="display: none;
                   font-size: 13px;
                   margin-left: 12px;
                   white-space: normal;
                   word-break: break-word;
                   overflow-wrap: break-word;
                   max-width: 120px;">
                                        {{ $leave->reason }}
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($leave->status === 'approved')
                                <div class="d-flex align-items-center text-success fw-semibold">
                                    <i class="bi bi-check2 me-1"></i> Approved
                                </div>
                                @elseif ($leave->status === 'pending')
                                <div class="d-flex align-items-center text-warning fw-semibold">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Pending
                                </div>
                                @elseif ($leave->status === 'rejected')
                                <div class="d-flex align-items-center text-muted fw-semibold">
                                    <i class="bi bi-dash me-1"></i> Cancel
                                </div>
                                @endif
                            </td>
                            {{-- ✅ OPTIONS --}}
                            <td style="position: relative;">
                                <button type="button" class="btn p-0 options-btn">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>

                                <div class="options-box shadow-sm bg-white rounded" style="display:none; position:absolute; top:100%; right:0; z-index:10; min-width: 120px; border:1px solid #ccc;">
                                    <ul class="list-unstyled mb-0">
                                        <li class="px-2 py-2 edit-option" style="cursor:pointer;">
                                            <i class="bi bi-pen me-2"></i> Edit
                                        </li>
                                        <li class="px-2 py-2 cancel-option" onclick="submitLeaveCancel({{ $leave->id }}, '{{ $leave->status }}')" style="cursor:pointer;">
                                            <i class="bi bi-x-circle me-2"></i> Cancel request
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No leave records found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot style="height: 40px;">
                        <tr>
                            <td colspan="7">
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="submit-btn" id="add-leave-btn">Add Leave</button>
                                </div>
                            </td>
                        </tr>
                    </tfoot>
                </table>
                <form id="leave-cancel-form" method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>

            </div>
        </div>

        <!-- ✅ Leave Form Panel -->
        <div id="leave-form-panel" style="display: none; position: fixed; top: 0; right: 0; width: 400px; height: 100%; background-color: #ffffff; box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1); z-index: 1000; padding: 20px; overflow-y: auto;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold">ADD LEAVE</h5>
                <i class="bi bi-x-lg fw-bold" id="cancel-btn" style="cursor: pointer;"></i>
            </div>

            <form id="leave-form" method="POST" action="{{ route('intern.leave.store') }}">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                <!-- ✅ Profile -->
                <div class="profile-card d-flex align-items-center mb-4"
                    style="background-color: #f3f5fc; padding: 10px; border-radius: 10px; gap: 15px;">
                    <img src="{{ $avatarUrl }}" alt="Profile"
                        style="width: 50px; height: 50px; border-radius: 50%;">
                    <div class="flex-grow-1">
                        <p class="mb-0 fw-bold" style="font-size: 16px;">{{ $fullName }}</p>
                        <small>{{ $positionTitle }}</small>
                    </div>
                    <span class="badge text-black" style="background-color:#B1BBE7; border-radius:4px;">Intern</span>
                </div>

                <!-- ✅ Leave Type -->
                <div class="mb-4">
                    <label class="form-label fw-bold">LEAVE TYPE</label>
                    <div class="d-flex flex-wrap gap-2 mt-2" id="leave-type-group">
                        <button type="button" class="btn btn-outline-dark btn-sm leave-type-option">Sick Leave</button>
                        <button type="button" class="btn btn-outline-dark btn-sm leave-type-option">Business</button>
                        <button type="button" class="btn btn-outline-dark btn-sm leave-type-option">Vacation</button>
                        <button type="button" class="btn btn-outline-dark btn-sm leave-type-option">Other</button>
                    </div>
                    <input type="hidden" id="leave-type" name="leave_type" required>
                </div>

                <!-- ✅ Start-End Date -->
                <div class="mb-4">
                    <label class="form-label fw-bold">START - END DATE</label>

                    <!-- ✅ Hidden inputs -->
                    <input type="hidden" name="start_date" id="startDateInput">
                    <input type="hidden" name="end_date" id="endDateInput">

                    <!-- ✅ Calendar container -->
                    <div class="calendar-container">
                        <!-- ✅ Calendar header -->
                        <div class="calendar-header">
                            <div class="d-flex align-items-center gap-2">
                                <span class="month-name" id="monthName">May 2025</span>
                                <!-- <select id="yearSelect" class="year-select"></select> -->
                            </div>
                            <div class="nav-buttons">
                                <button id="prevMonth" type="button"><i class="fa-solid fa-chevron-left"></i></button>
                                <button id="nextMonth" type="button"><i class="fa-solid fa-chevron-right"></i></button>
                            </div>
                        </div>

                        <!-- ✅ Day names -->
                        <div class="day-names">
                            <div>Sun</div>
                            <div>Mon</div>
                            <div>Tue</div>
                            <div>Wed</div>
                            <div>Thu</div>
                            <div>Fri</div>
                            <div>Sat</div>
                        </div>

                        <!-- ✅ Dates -->
                        <div class="calendar-dates" id="calendarDates"></div>

                        <!-- ✅ Date selectors -->
                        <div class="date-buttons">
                            <div class="date-button" id="startDateButton">
                                <h5>Start date</h5>
                                <span>Select date</span>
                            </div>
                            <div class="date-button" id="endDateButton">
                                <h5>End date</h5>
                                <span>Select date</span>
                            </div>
                        </div>

                        <!-- ✅ Duration box (ใหม่) -->
                        <div class="duration-box">
                            <div class="duration-left-bar"></div>
                            <div class="duration-content">
                                <div style="font-size: 14px; color: #555;">Duration</div>
                                <div id="duration-value" style="font-weight: 600;">0 days</div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- ✅ Start & End Time -->
                <div class="mb-4">
                    <label class="form-label fw-bold">TIME LEAVE</label>
                    <div class="d-flex flex-wrap gap-3 mt-2">
                        <!-- Start time -->
                        <div class="time-box">
                            <span class="time-label">Start time</span>
                            <div class="time-wrapper">
                                <input type="time" id="start-time" name="time_start" class="time-input" value="00:00">
                            </div>
                        </div>

                        <!-- End time -->
                        <div class="time-box">
                            <span class="time-label">End time</span>
                            <div class="time-wrapper">
                                <input type="time" id="end-time" name="time_end" class="time-input" value="00:00">
                            </div>
                        </div>
                    </div>
                </div>


                <!-- ✅ Reason -->
                <div class="mb-4">
                    <label for="reason" class="form-label fw-bold">REASON</label>
                    <textarea id="reason" name="reason" class="form-control" rows="3" placeholder="Enter reason..."></textarea>
                </div>

                <div class="d-flex justify-content-end mt-2">
                    <button type="submit" class="custom-submit-btn">Submit</button>
                </div>
            </form>
        </div>


        <!-- Leave Form Panel -->
    </div>

</div>

@endsection

<!-- แก้ไข Script ให้รองรับปฏิทิน START - END DATE ที่เลือกได้จริง -->

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const addLeaveBtn = document.getElementById('add-leave-btn');
        const leaveFormPanel = document.getElementById('leave-form-panel');
        const cancelBtn = document.getElementById('cancel-btn');
        const leaveForm = document.getElementById('leave-form');
        const leaveTable = document.getElementById('leave-table');

        let isEditing = false;
        let editingRow = null;

        if (addLeaveBtn) {
            addLeaveBtn.addEventListener('click', () => {
                leaveFormPanel.style.display = 'block';
                leaveFormPanel.scrollTop = 0;
                leaveForm.reset();
                isEditing = false;
                editingRow = null;
                document.getElementById('duration-value').textContent = `0 days`;
                document.querySelectorAll('.leave-type-option').forEach(b => b.classList.remove('active'));

                // ✅ Reset state
                startDate = null;
                endDate = null;
                document.getElementById("startDateInput").value = "";
                document.getElementById("endDateInput").value = "";
                startDateButton.innerHTML = `<h5>Start date</h5><span>Select date</span>`;
                endDateButton.innerHTML = `<h5>End date</h5><span>Select date</span>`;

                // ✅ Remove highlight from calendar
                document.querySelectorAll('.calendar-dates div').forEach(el => {
                    el.classList.remove('selected', 'in-range');
                });
            });
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => {
                leaveFormPanel.style.display = 'none';

                // ✅ Reset state
                startDate = null;
                endDate = null;
                document.getElementById("startDateInput").value = "";
                document.getElementById("endDateInput").value = "";
                startDateButton.innerHTML = `<h5>Start date</h5><span>Select date</span>`;
                endDateButton.innerHTML = `<h5>End date</h5><span>Select date</span>`;
                document.getElementById("duration-value").textContent = `0 days`;

                document.querySelectorAll('.calendar-dates div').forEach(el => {
                    el.classList.remove('selected', 'in-range');
                });
            });
        }


        // ✅ Leave type selector
        document.querySelectorAll('.leave-type-option').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.leave-type-option').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('leave-type').value = this.textContent.trim();
            });
        });

        // ✅ Start-End Calendar Variables
        const monthName = document.getElementById("monthName");
        const yearSelect = document.getElementById("yearSelect");
        const calendarDates = document.getElementById("calendarDates");
        const startDateButton = document.getElementById("startDateButton");
        const endDateButton = document.getElementById("endDateButton");
        const prevMonth = document.getElementById("prevMonth");
        const nextMonth = document.getElementById("nextMonth");

        let today = new Date();
        let currentMonth = today.getMonth();
        let currentYear = today.getFullYear();
        let activeButton = null;
        let startDate = null;
        let endDate = null;

        // function populateYears() {
        //     for (let i = currentYear - 50; i <= currentYear + 50; i++) {
        //         const option = document.createElement("option");
        //         option.value = i;
        //         option.textContent = i;
        //         if (i === currentYear) option.selected = true;
        //         yearSelect.appendChild(option);
        //     }
        // }

        function updateCalendar() {
            monthName.textContent = new Date(currentYear, currentMonth).toLocaleString("default", {
                month: "long",
                year: "numeric"
            });
            renderDates(currentYear, currentMonth);
        }

        function renderDates(year, month) {
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            calendarDates.innerHTML = "";

            for (let i = 0; i < firstDay; i++) {
                const emptyDiv = document.createElement("div");
                calendarDates.appendChild(emptyDiv);
            }

            for (let i = 1; i <= daysInMonth; i++) {
                const dateDiv = document.createElement("div");
                dateDiv.textContent = i;
                const selectedDateObj = new Date(year, month, i);
                const isoDate = selectedDateObj.toLocaleDateString('sv-SE');

                dateDiv.classList.remove("selected", "in-range");

                if (startDate === isoDate) {
                    dateDiv.classList.add("selected");
                }

                if (endDate === isoDate) {
                    dateDiv.classList.add("selected");
                }

                if (startDate && endDate && new Date(startDate) < selectedDateObj && selectedDateObj < new Date(endDate)) {
                    dateDiv.classList.add("in-range");
                }

                dateDiv.addEventListener("click", () => {
                    if (activeButton === "start") {
                        startDate = isoDate;
                        document.getElementById("startDateInput").value = isoDate;
                        startDateButton.innerHTML = `<h5>Start date</h5><span>${isoDate}</span>`;
                    } else if (activeButton === "end") {
                        if (startDate && selectedDateObj < new Date(startDate)) {
                            alert("End date cannot be earlier than Start date!");
                            return;
                        }
                        endDate = isoDate;
                        document.getElementById("endDateInput").value = isoDate;
                        endDateButton.innerHTML = `<h5>End date</h5><span>${isoDate}</span>`;
                    }
                    updateCalendar();
                    updateDuration();
                });

                calendarDates.appendChild(dateDiv);
            }
        }

        function updateDuration() {
            if (startDate && endDate) {
                const duration = calculateDuration(startDate, endDate);
                document.getElementById("duration-value").textContent = `${duration} days`;
            } else {
                document.getElementById("duration-value").textContent = `0 days`;
            }
        }

        prevMonth.addEventListener("click", () => {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            updateCalendar();
        });

        nextMonth.addEventListener("click", () => {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            updateCalendar();
        });

        // yearSelect.addEventListener("change", (e) => {
        //     currentYear = parseInt(e.target.value);
        //     updateCalendar();
        // });

        startDateButton.addEventListener("click", () => {
            activeButton = "start";
            startDateButton.classList.add("active");
            endDateButton.classList.remove("active");
        });

        endDateButton.addEventListener("click", () => {
            activeButton = "end";
            endDateButton.classList.add("active");
            startDateButton.classList.remove("active");
        });

        // populateYears();
        updateCalendar();

        // ✅ ดึงข้อมูลจาก localStorage
        function loadLeavesFromLocalStorage() {
            const leaves = JSON.parse(localStorage.getItem('leaves')) || [];
            leaves.forEach(leave => appendLeaveToTable(leave));
        }

        function calculateDuration(start, end) {
            const startDate = new Date(start);
            const endDate = new Date(end);
            const diff = endDate - startDate;
            return Math.ceil(diff / (1000 * 60 * 60 * 24)) + 1;
        }

    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        const picker = new Litepicker({
            element: document.getElementById('datepicker-wrapper'), // ✅ จุดยึดคือกล่องทั้งหมด
            parentEl: document.body, // ✅ เพื่อให้ popup ลอยอิสระ
            position: 'auto', // ✅ หรือ 'left-start', 'top-start' ก็ได้
            singleMode: false,
            numberOfMonths: 1,
            numberOfColumns: 1,
            format: 'MMM D, YYYY',
            autoApply: true,
            dropdowns: {
                months: false,
                years: false
            },
            setup: (picker) => {
                picker.on('selected', (startDate, endDate) => {
                    const start = startDate.format('YYYY-MM-DD');
                    const end = endDate.format('YYYY-MM-DD');
                    const url = new URL(window.location.href);
                    url.searchParams.set('start', start);
                    url.searchParams.set('end', end);
                    window.location.href = url.toString();
                });
            }
        });

        // ✅ เปิดปฏิทินเมื่อคลิกที่กล่องทั้งหมด
        document.getElementById('datepicker-wrapper').addEventListener('click', () => {
            // ✅ รอให้ DOM render layout เสร็จก่อนแสดง
            setTimeout(() => picker.show(), 10);
        });

        // ✅ โหลดค่าปัจจุบันจาก URL
        const urlParams = new URLSearchParams(window.location.search);
        const startParam = urlParams.get('start');
        const endParam = urlParams.get('end');

        if (startParam && endParam) {
            const startFormatted = new Date(startParam).toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric'
            });
            const endFormatted = new Date(endParam).toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric'
            });
            document.getElementById('daterange-picker').value = `${startFormatted} - ${endFormatted}`;
        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.options-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const optionsBox = btn.nextElementSibling;

                // ซ่อนเมนูอื่นก่อน
                document.querySelectorAll('.options-box').forEach(box => {
                    if (box !== optionsBox) box.style.display = 'none';
                });

                // toggle เมนูนี้
                optionsBox.style.display = optionsBox.style.display === 'block' ? 'none' : 'block';

                // ป้องกันคลิกทะลุ
                e.stopPropagation();
            });
        });

        // ซ่อนเมนูเมื่อคลิกข้างนอก
        document.addEventListener('click', () => {
            document.querySelectorAll('.options-box').forEach(box => {
                box.style.display = 'none';
            });
        });



        // กด Cancel request (ใส่ฟังก์ชันที่ต้องการตรงนี้)
        document.querySelectorAll('.cancel-option').forEach(item => {
            item.addEventListener('click', () => {
                const row = item.closest('tr');
                const leaveId = row.getAttribute('data-id');
                const status = row.getAttribute('data-status');

                if (status !== 'pending') {
                    alert('Only pending requests can be cancelled.');
                    return;
                }

                if (confirm("Are you sure you want to cancel this leave request?")) {
                    const form = document.getElementById('leave-cancel-form');
                    form.action = `/intern/leaves/${leaveId}`;
                    form.submit();
                }
            });
        });
        // กด Edit (เดี๋ยวเชื่อมกับ form)
        document.querySelectorAll('.edit-option').forEach(item => {
            item.addEventListener('click', function() {
                const row = this.closest('tr');
                const leaveId = row.getAttribute('data-id');

                // ✅ ดึงค่าจาก row
                const leaveType = row.children[0].textContent.trim();
                const duration = row.children[1].textContent.trim();
                const dateRange = row.children[2].textContent.trim().split(' - ');
                const startTime = row.children[3].textContent.trim() || '';
                const endTime = row.children[4].textContent.trim() || '';
                const reason = row.querySelector('.reason-text')?.textContent.trim() || '';

                // ✅ เปิดฟอร์มและกรอกข้อมูล
                document.getElementById('leave-form-panel').style.display = 'block';
                document.getElementById('leave-type').value = leaveType;
                document.querySelectorAll('.leave-type-option').forEach(b => {
                    b.classList.toggle('active', b.textContent.trim() === leaveType);
                });

                // ✅ set start/end date
                const start = convertToISO(dateRange[0]);
                const end = convertToISO(dateRange[1]);

                document.getElementById("startDateInput").value = start;
                document.getElementById("endDateInput").value = end;
                document.getElementById("startDateButton").innerHTML = `<h5>Start date</h5><span>${start}</span>`;
                document.getElementById("endDateButton").innerHTML = `<h5>End date</h5><span>${end}</span>`;
                document.getElementById("duration-value").textContent = duration;

                // ✅ เวลา
                document.getElementById('start-time').value = formatTimeInput(startTime);
                document.getElementById('end-time').value = formatTimeInput(endTime);

                // ✅ เหตุผล
                document.getElementById('reason').value = reason;

                // ✅ เปลี่ยน action และ method
                const form = document.getElementById('leave-form');
                const formMethod = document.getElementById('form-method');
                form.action = `/intern/leave/${leaveId}`;
                formMethod.value = 'PUT';

                // ✅ scroll ขึ้นบนสุด
                document.getElementById('leave-form-panel').scrollTop = 0;
            });
        });

        // 🛠️ helper แปลง "01 May 2025" → "2025-05-01"
        function convertToISO(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('sv-SE');
        }

        // 🛠️ helper เวลา → HH:mm
        function formatTimeInput(timeStr) {
            if (!timeStr || timeStr.toLowerCase() === 'n/a') return '';

            // แปลงเป็น [h, m] เช่น 5:00 → ['5', '00']
            const parts = timeStr.split(':');

            if (parts.length === 2) {
                const hour = parts[0].padStart(2, '0'); // เติม 0 ด้านหน้า
                const minute = parts[1].padStart(2, '0');
                return `${hour}:${minute}`;
            }

            return '';
        }

        const addLeaveBtn = document.getElementById('add-leave-btn');
        addLeaveBtn?.addEventListener('click', () => {
            const form = document.getElementById('leave-form');
            const formMethod = document.getElementById('form-method');

            // ✅ เปลี่ยนกลับไปที่หน้า store
            form.action = "{{ route('intern.leave.store') }}";
            formMethod.value = 'POST';
        });

    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.reason-toggle').forEach(button => {
            button.addEventListener('click', function() {
                const reasonText = this.nextElementSibling;
                reasonText.style.display = reasonText.style.display === 'none' ? 'block' : 'none';
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterBtn = document.getElementById('filter-btn');
        const dropdown = document.getElementById('filter-dropdown');
        const tbody = document.querySelector('#leave-table');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const radios = document.querySelectorAll('input[name="filter-order"]');

        // Toggle dropdown
        filterBtn.addEventListener('click', function(e) {
            dropdown.style.display = dropdown.style.display === 'none' || dropdown.style.display === '' ?
                'block' :
                'none';
            e.stopPropagation();
        });

        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target) && !filterBtn.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        // Filter logic
        radios.forEach(radio => {
            radio.addEventListener('change', function() {
                const order = this.value;

                const sorted = [...rows].sort((a, b) => {
                    const dateA = new Date(a.dataset.date);
                    const dateB = new Date(b.dataset.date);
                    return order === 'asc' ? dateA - dateB : dateB - dateA;
                });

                tbody.innerHTML = '';
                sorted.forEach(row => tbody.appendChild(row));
            });
        });
    });
</script>


<!-- ✅ JavaScript สำหรับ Search Bar -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('search-input');
        const tableBody = document.getElementById('leave-table');
        const rows = tableBody.querySelectorAll('tr');

        // ✅ กรองผลลัพธ์
        function filterRows() {
            const keyword = searchInput.value.toLowerCase().trim();
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterRows);

        document.getElementById('original-search-btn').addEventListener('click', () => {
            const container = document.getElementById('search-container');
            container.style.display = container.style.display === 'none' ? 'block' : 'none';
            searchInput.focus();
        });

        document.getElementById('search-btn_input').addEventListener('click', filterRows);

        // ✅ ซ่อนเมื่อคลิกนอก
        document.addEventListener('click', function(event) {
            const searchContainer = document.getElementById('search-container');
            const filterDropdown = document.getElementById('filter-dropdown');
            const searchBtn = document.getElementById('original-search-btn');
            const filterBtn = document.getElementById('filter-btn');

            // ✅ ซ่อน search หากคลิกนอกทั้ง input และปุ่มเปิด
            if (!searchContainer.contains(event.target) && !searchBtn.contains(event.target)) {
                searchContainer.style.display = 'none';
            }

            // ✅ ซ่อน filter หากคลิกนอกทั้ง dropdown และปุ่มเปิด
            // if (!filterDropdown.contains(event.target) && !filterBtn.contains(event.target)) {
            //     filterDropdown.style.display = 'none';
            // }
        });

    });
</script>