@extends('layouts.dashboard_before_approve.internLayout')


@php
use Illuminate\Support\Str;

$intern = Auth::guard('intern')->user();
$fullName = $intern->first_name . ' ' . Str::substr($intern->last_name, 0, 1) . '.'; // เช่น "Nicharee S."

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
  input[type="time"]::-webkit-calendar-picker-indicator {
    display: none;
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

  .agenda-table {
    width: 100%;
    border-collapse: separate;
    /* Ensures spacing between rows */
    border-spacing: 0 15px;
    /* Adds vertical space between rows */
  }

  .agenda-table thead th {
    background-color: #f3f5fc;
    /* Light blue header background */
    font-weight: bold;
    padding: 10px;
    border-radius: 8px 8px 0 0;
    /* Rounded top corners */
    text-align: left;
  }

  .agenda-table tbody tr {
    background-color: #ffffff;
    /* White background for rows */
    box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
    /* Subtle shadow */
    border-radius: 8px;
    /* Rounded corners for row edges */
  }

  .agenda-table tbody td {
    padding: 10px;
    text-align: center;
    /* Center-align text */
    vertical-align: middle;
    /* Align vertically */
  }

  td span {
    padding-right: 9px;
    padding-left: 9px;
    padding-top: 3px;
    padding-bottom: 3px;
    width: 40px;
    background-color: #474BC2;
    color: #fff;
    text-align: center;
    border-radius: 4px;
  }

  .agenda-table tbody tr td:nth-child(3) {
    text-align: left;
    /* Left-align text in the Activity column */
  }

  a .bi-box-arrow-up-right {
    color: #000;
  }

  .edit-card {
    display: none;
    /* Initially hidden */
    margin-top: 20px;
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

  .custom-filter-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 16px;
    background-color: white;
    color: #222;
    border: 1.5px solid #d1d1d1;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.2s ease-in-out;
  }

  .custom-filter-btn i {
    font-size: 18px;
    font-weight: bold;
  }

  .custom-filter-btn:hover {
    background-color: #f9f9f9;
    border-color: #aaa;
  }


  .filter-option {
    padding: 6px 12px;
    display: block;
    cursor: pointer;
  }

  .filter-option input[type="radio"] {
    margin-right: 6px;
  }


  .site-type-remote {
    padding: 3px 9px;
    background-color: #BE9DFE80;
    color: #8165B7;
    /* border: 1px solid #8165B7; */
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
    /* border: 1px solid #C35C18; */
    text-align: center;
    border-radius: 4px;
    font-size: 14px;
    display: inline-block;
    width: fit-content;
  }

  .site-type-holiday {
    padding: 3px 9px;
    background-color: #C5F6C880;
    color: #2F9E44;
    /* border: 1px solid #2F9E44; */
    text-align: center;
    border-radius: 4px;
    font-size: 14px;
    display: inline-block;
    width: fit-content;
  }

  .site-type-weekend {
    padding: 3px 9px;
    background-color: #D0EBFF80;
    color: rgb(96, 167, 230);
    /* border: 1px solid #1C7ED6; */
    text-align: center;
    border-radius: 4px;
    font-size: 14px;
    display: inline-block;
    width: fit-content;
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
      <div class="card p-3 mb-3" style="background-color: #ffffff;  border: 1px solid #c2c9f2; border-radius: 8px;">

        <!-- Row for INTERN PROFILE and Button -->
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h4 class="fw-bold" style="padding-left: 10px;">INTERN PROFILE</h4>
          <button class="btn btn-primary"
            style="width:40px; height:40px; display:flex; justify-content: center; align-items: center;"
            onclick="window.location.href='{{ url('/intern/edit_profile') }}'">
            <img src="../assets/icon/edit.png" style="width:15px;height:15px;" alt="">
          </button>
        </div>

        <!-- Profile Details -->
        <div class="row mt-1">
          <div class="col-md-1">
            <img
              id="profileImage"
              src="{{ $avatarUrl }}"
              alt="Profile"
              class="profile-photo"
              style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; cursor: pointer;"
              onclick="window.location.href='{{ url('/intern/intern_profile') }}'" />
          </div>
          <div class="col-md-11">
            <h5 class="text-start" style="padding-left: 10px; margin-bottom: 12px;">
              {{ $intern->first_name }} {{ $intern->last_name }}
            </h5>

            <div class="row mt-1">
              <div class="col-md-4">
                <p style="padding-left: 10px; margin-bottom: 4px;">Position</p>
                <p style="padding-left: 10px; margin-bottom: 0;">
                  {{ $applicationSuccess->program->title ?? $application->program->title ?? '-' }}
                </p>
              </div>

              <div class="col-md-4">
                <p style="margin-bottom: 4px;">Phone Number</p>
                <p style="margin-bottom: 0;">
                  {{ $intern->phone_number ?? '-' }}
                </p>
              </div>

              <div class="col-md-4">
                <p style="margin-bottom: 4px;">Email Address</p>
                <p style="margin-bottom: 0;">
                  {{ $intern->email ?? '-' }}
                </p>
              </div>
            </div>
          </div>

          @if ($applicationSuccess)
          <!-- Attendance Details -->
          <div class="col-md-12">
            <div class="row mt-3 d-flex justify-content-center gap-3 flex-wrap">

              <!-- Total Attendance -->
              <div class="card p-3" style="width: 230px; border-radius: 6px; background-color: #D1D1F0;">
                <div class="d-flex align-items-center gap-3">
                  <div style="background-color: #EAEAFD; border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                    <img src="{{ asset('assets/icon/calendar-time-1.png') }}" alt="" style="width: 24px; height: 24px;">
                  </div>
                  <div>
                    <h4 class="mb-0">{{ $totalAttendance }}</h4>
                    <small class="text-muted">Total Attendance</small>
                  </div>
                </div>
              </div>

              <!-- Avg Time In -->
              <div class="card p-3" style="width: 230px; border-radius: 6px; background-color: #D1D1F0;">
                <div class="d-flex align-items-center gap-3">
                  <div style="background-color: #EAEAFD; border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                    <img src="{{ asset('assets/icon/sign-out-1.png') }}" alt="" style="width: 24px; height: 24px;">
                  </div>
                  <div>
                    <h4 class="mb-0">{{ $avgTimeInFormatted }}</h4>
                    <small class="text-muted">Avg Time In</small>
                  </div>
                </div>
              </div>

              <!-- Avg Time Out -->
              <div class="card p-3" style="width: 230px; border-radius: 6px; background-color: #D1D1F0;">
                <div class="d-flex align-items-center gap-3">
                  <div style="background-color: #EAEAFD; border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                    <img src="{{ asset('assets/icon/signout-1.png') }}" alt="" style="width: 24px; height: 24px;">
                  </div>
                  <div>
                    <h4 class="mb-0">{{ $avgTimeOutFormatted }}</h4>
                    <small class="text-muted">Avg Time Out</small>
                  </div>
                </div>
              </div>

              <!-- Supervisor -->
              <div class="card p-3" style="width: 230px; border-radius: 6px; background-color: #D1D1F0;">
                <div class="d-flex align-items-center gap-3">
                  <div style="background-color: #EAEAFD; border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-person-fill" style="font-size: 24px;"></i>
                  </div>
                  <div>
                    <h5 class="mb-0">
                      {{ $fullNameSupervisor}}
                    </h5>
                    <small class="text-muted">Supervisor</small>
                  </div>
                </div>
              </div>


            </div>
          </div>
          @endif
        </div>
      </div>

      @if ($applicationSuccess)
      <!-- Attendance History -->
      <div class="card p-3 mt-4" style="background-color: #ffffff; border: 1px solid #c2c9f2; border-radius: 8px;">
        <div class="d-flex justify-content-between align-items-center mb-3 mt-3">
          <h5 class="fw-bold ms-4">ATTENDANCE HISTORY</h5>

          <!-- Filter Dropdown -->
          <div style="position: relative; display: inline-block; margin-right: 40px;">
            <!-- <button id="filter-btn" class="custom-filter-btn">
              <i class="bi bi-funnel"></i>
              <span>Filters</span>
            </button> -->
            <button id="filter-btn" class="btn"
              style="position: relative; display: inline-flex; align-items: center; gap: 6px;
         background-color: #fff; border: 1px solid #d1d1d1; color: #000; padding: 6px 14px; border-radius: 4px;">
              <i class="bi bi-funnel" style="font-size: 18px;"></i> Filters
            </button>


            <div id="filter-dropdown" style="display: none; position: absolute; z-index: 1000; margin-top: 6px;
      background: #fff; border: 1px solid #d1d1d1; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); min-width: 150px; padding: 10px;">

              <!-- Select month -->
              <!-- Dropdown เดือน -->
              <div class="mb-2">
                <label for="filter-month" style="font-size: 14px;">Select Month</label>
                <select id="filter-month" class="form-select form-select-sm" style="font-size: 14px;" onchange="submitFilter()">
                  @foreach ($months as $month)
                  <option value="{{ $month }}" {{ $selectedMonth == $month ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::parse($month)->format('F Y') }}
                  </option>
                  @endforeach
                </select>
              </div>

              <!-- Order by -->
              <!-- <label class="filter-option d-flex align-items-center gap-2 mb-1">
                <input type="radio" name="order" value="desc" {{ $order == 'desc' ? 'checked' : '' }} onchange="submitFilter()">
                <span style="font-size: 14px;">The newest</span>
              </label>
              <label class="filter-option d-flex align-items-center gap-2">
                <input type="radio" name="order" value="asc" {{ $order == 'asc' ? 'checked' : '' }} onchange="submitFilter()">
                <span style="font-size: 14px;">The oldest</span>
              </label> -->
            </div>
          </div>

        </div>

        <div class="row gx-4 gy-4 justify-content-center" style="margin: 0px 6px 0px 0px;">
          @foreach ($attendanceRecords as $record)
          <div class="col-md-4 d-flex justify-content-center">
            <div class="p-4 rounded bg-light w-100" style="background-color: #f9faff; max-width: 320px;">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span><i class="bi bi-clock me-1"></i> {{ \Carbon\Carbon::parse($record['date'])->format('M d, Y') }}</span>
                @if ($record['calendar_type'] === 'Holiday')
                <span class="site-type-holiday">Holiday</span>
                @elseif ($record['calendar_type'] === 'Weekend')
                <span class="site-type-weekend">Weekend</span>
                @elseif ($record['work_type'] === 'remote')
                <span class="site-type-remote">WFH</span>
                @elseif ($record['work_type'] === 'onsite')
                <span class="site-type-onsite">WFO</span>
                @endif
              </div>

              <div class="d-flex justify-content-between mt-3">
                <div>
                  <div class="fw-semibold text-muted" style="font-size: 14px;">Time In</div>
                  <div class="time-value">
                    {{ $record['check_in'] ? \Carbon\Carbon::parse($record['check_in'])->format('H:i') : '-' }}
                  </div>
                </div>
                <div>
                  <div class="fw-semibold text-muted" style="font-size: 14px;">Time Out</div>
                  <div class="time-value">
                    {{ $record['check_out'] ? \Carbon\Carbon::parse($record['check_out'])->format('H:i') : '-' }}
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
        <br>


        <!-- Pagination -->
        <div>
          <ul class="pagination custom-pagination justify-content-end mb-0 me-3">

            {{-- Previous --}}
            <li class="page-item previous {{ $page == 1 ? 'disabled' : '' }}">
              <a class="page-link" href="{{ $page > 1 ? route('intern.profile.index', ['month' => $selectedMonth, 'page' => $page - 1, 'per_page' => $perPage]) : '#' }}">
                <i class="bi bi-chevron-left"></i> <span>Previous</span>
              </a>
            </li>

            {{-- Page numbers --}}
            @for ($i = 1; $i <= $totalPages; $i++)
              @if ($i==1 || $i==$totalPages || abs($i - $page) <=1)
              <li class="page-item {{ $i == $page ? 'active' : '' }}">
              <a class="page-link" href="{{ route('intern.profile.index', ['month' => $selectedMonth, 'page' => $i, 'per_page' => $perPage]) }}">{{ $i }}</a>
              </li>
              @elseif ($i == 2 && $page > 3)
              <li class="page-item disabled"><span class="page-link">…</span></li>
              @elseif ($i == $totalPages - 1 && $page < $totalPages - 2)
                <li class="page-item disabled"><span class="page-link">…</span></li>
                @endif
                @endfor

                {{-- Next --}}
                <li class="page-item next {{ $page == $totalPages ? 'disabled' : '' }}">
                  <a class="page-link" href="{{ $page < $totalPages ? route('intern.profile.index', ['month' => $selectedMonth, 'page' => $page + 1, 'per_page' => $perPage]) : '#' }}">
                    <span>Next</span> <i class="bi bi-chevron-right"></i>
                  </a>
                </li>

          </ul>
        </div>
      </div>
      @endif
    </div>
  </div>

</div>

@endsection

<!-- <script>
  // alert("JS loaded ✅"); // ✅ แค่เช็กว่า script โหลดจริงไหม
  function submitPerPage() {
    const select = document.getElementById('perPageSelect');
    const input = document.getElementById('hiddenPerPageInput');
    const form = document.getElementById('hiddenPerPageForm');

    input.value = select.value;
    form.submit();
  }
</script> -->

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const filterBtn = document.getElementById("filter-btn");
    const filterDropdown = document.getElementById("filter-dropdown");

    // ✅ toggle dropdown
    filterBtn.addEventListener("click", function(e) {
      filterDropdown.style.display =
        filterDropdown.style.display === "block" ? "none" : "block";
    });

    // ✅ close dropdown when clicking outside
    document.addEventListener("click", function(e) {
      if (!filterBtn.contains(e.target) && !filterDropdown.contains(e.target)) {
        filterDropdown.style.display = "none";
      }
    });
  });

  // ✅ submit filter when month/order is changed
  function submitFilter() {
    console.log("SubmitFilter called");
    const month = document.getElementById("filter-month").value;
    const order =
      document.querySelector('input[name="order"]:checked')?.value ?? "desc";

    const url = new URL(window.location.href);
    url.searchParams.set("month", month);
    url.searchParams.set("order", order);
    url.searchParams.set("page", 1); // reset to first page
    window.location.href = url.toString();
  }
</script>


<!-- Edit Card -->
<!-- <div id="editCard" class="card p-3 mb-3 edit-card" style="background-color: #f8f9fc;">
            <h3 class="fw-bold">Edit Profile</h3>
            <form>
              <div class="mb-3">
                <label for="firstName" class="form-label">First Name</label>
                <input type="text" class="form-control" id="firstName" value="Nicharee">
              </div>
              <div class="mb-3">
                <label for="lastName" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="lastName" value="Seatthananont">
              </div>
              <div class="mb-3">
                <label for="position" class="form-label">Position</label>
                <input type="text" class="form-control" id="position" value="UX/UI Designer Trainee">
              </div>
              <div class="mb-3">
                <label for="phoneNumber" class="form-label">Phone Number</label>
                <input type="text" class="form-control" id="phoneNumber" value="(+66)824941461">
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" value="niccy0901@gmail.com">
              </div>
              <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
          </div> -->