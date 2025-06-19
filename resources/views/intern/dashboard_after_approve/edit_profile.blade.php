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
        /* position: relative; */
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

    /* .submit-btn {
        width: 100px;
        height: 25px;
        font-size: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 1px solid black;
        background-color: #fff;
        border-radius: 4px;
    } */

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
            <div class="card p-5 mb-3" style="background-color: #ffffff; border: 1px solid #c2c9f2; border-radius: 8px;">

                <!-- Row for INTERN PROFILE and Button -->
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h4 class="fw-bold">EDIT PROFILE</h4>
                    <a href="{{ route('intern.profile.index') }}"
                        style="background-color: #c2c9f2; color: #333; border-radius: 6px; padding: 6px 16px; font-weight: 500; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; border: none; text-decoration: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M15.41 16.59L10.83 12l4.58-4.59L14 6l-6 6 6 6z" />
                        </svg>
                        <span>Back</span>
                    </a>
                </div>

                <!-- Row for Profile Image
                <div class="col-md-1">
                    <img
                        id="profileImage"
                        src="{{ $avatarUrl }}"
                        alt="Profile"
                        class="profile-photo"
                        style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; cursor: pointer;"
                        onclick="window.location.href='{{ url('/intern/intern_profile') }}'" />
                </div> -->

                <form action="{{ route('intern.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- Avatar + Upload -->
                    <div class="text-start mb-3" style="max-width: 400px;">
                        <img src="{{ $avatarUrl }}" alt="Profile" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 10px;">

                        <div class="input-group mb-1" style="cursor: pointer; border: 1px solid #000; border-radius: 4px; overflow: hidden;" onclick="document.getElementById('avatar').click();">
                            <span class="input-group-text file-label border-0"
                                style="background-color: #474BC2; color: white; transition: background-color 0.3s;"
                                onmouseover="this.style.backgroundColor='#373ba8'"
                                onmouseout="this.style.backgroundColor='#474BC2'">
                                <i class="bi bi-file-earmark"></i>
                            </span>
                            <input type="text" class="form-control border-0" id="avatarFileName" placeholder="Choose a profile image" readonly>
                        </div>

                        <input type="file" id="avatar" name="avatar" class="d-none" accept="image/*"
                            onchange="document.getElementById('avatarFileName').value = this.files[0]?.name || ''">

                        <p class="mt-0 text-muted" style="font-size: 12px;">*Supports size up to 10 MB (image only)</p>
                    </div>

                    <!-- Form Fields -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="first_name" class="form-label fw-bold text-uppercase" style="font-size: 16px;">First Name</label>
                            <input type="text" id="first_name" name="first_name"
                                class="form-control border-dark" style="max-width: 400px;"
                                value="{{ $intern->first_name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-bold text-uppercase" style="font-size: 16px;">Email Address</label>
                            <input type="email" id="email" name="email"
                                class="form-control border-dark" style="max-width: 400px;"
                                value="{{ $intern->email }}" required>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label for="last_name" class="form-label fw-bold text-uppercase" style="font-size: 16px;">Last Name</label>
                            <input type="text" id="last_name" name="last_name"
                                class="form-control border-dark" style="max-width: 400px;"
                                value="{{ $intern->last_name }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label for="phone_number" class="form-label fw-bold text-uppercase" style="font-size: 16px;">Phone Number</label>
                            <input type="text" id="phone_number" name="phone_number"
                                class="form-control border-dark" style="max-width: 400px;"
                                value="{{ $intern->phone_number }}" required>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-end gap-2 mt-3" style="margin-right: 75px;">
                        <a href="{{ route('intern.profile.delete') }}"
                            style="background-color: white; color: black; border: 1px solid #ccc; border-radius: 4px;
               padding: 8px 16px; font-size: 13px; font-weight: 500;
               display: inline-flex; align-items: center; justify-content: center;
               text-decoration: none; transition: background-color 0.3s, color 0.3s;"
                            onmouseover="this.style.backgroundColor='#f2f2f2'; this.style.color='black';"
                            onmouseout="this.style.backgroundColor='white'; this.style.color='black';">
                            Delete Account
                        </a>

                        <!-- ปุ่ม Logout แบบ <a> ที่ใช้ JavaScript -->
                        <a href="#"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            style="background-color: #474BC2; color: white; border-radius: 4px;
          padding: 8px 16px; font-size: 13px; font-weight: 500;
          display: inline-flex; align-items: center; justify-content: center;
          text-decoration: none; transition: background-color 0.3s;"
                            onmouseover="this.style.backgroundColor='#373ba8';"
                            onmouseout="this.style.backgroundColor='#474BC2';">
                            Logout
                        </a>

                        <button type="submit"
                            style="background-color: #474BC2; color: white; border: none; border-radius: 4px;
               padding: 8px 16px; font-size: 13px; font-weight: 500;
               display: inline-flex; align-items: center; justify-content: center;
               transition: background-color 0.3s;"
                            onmouseover="this.style.backgroundColor='#373ba8';"
                            onmouseout="this.style.backgroundColor='#474BC2';">
                            Save
                        </button>
                    </div>
                </form>

                <!-- ฟอร์ม logout ซ่อน -->
                <form id="logout-form" action="{{ route('intern.logout') }}" method="POST" class="d-none">
                    @csrf
                </form>



            </div>
        </div>
    </div>

</div>

@endsection

<script>
    function updateAvatarFileName() {
        const input = document.getElementById('avatar');
        const fileNameField = document.getElementById('avatarFileName');
        fileNameField.value = input.files[0] ? input.files[0].name : '';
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