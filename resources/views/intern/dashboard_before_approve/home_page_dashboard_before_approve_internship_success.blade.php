@extends('layouts.dashboard_before_approve.internLayout')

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

    /* internship page */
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
        background-color: #eef3fb;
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
            <!-- Success Message Card -->
            <div class="container">
                <div class="card mx-auto" style="max-width: 600px; background-color:#ffffff; box-shadow:none; border:none;">
                    <div class="card-body text-center">
                        <img src="{{ asset('assets/img/application_success.png') }}"
                            alt="Success Image"
                            class="img-fluid mb-3"
                            style="max-height: 200px;">
                        <h1 class="card-title" style="font-size:32px;" data-translate="APPLICATION SUCCESSFUL">
                            APPLICATION SUCCESSFUL
                        </h1>
                        <p class="card-text" style="font-size:16px;">
                            <span data-translate="We have received your application! ">We have received your application! </span><br />
                            <span data-translate="Please wait to proceed to the next step in a few days">Please wait to proceed to the next step in a few days </span><br />
                            <span data-translate="and your application ID is">and your application ID is</span>
                        </p>
                        <h1 class="mb-4" id="applicationId" style="font-weight: bold; font-size:48px;">
                            {{ $application->application_id }}
                        </h1>

                        <a href="{{ url('intern/home_page_dashboard_before_approve_application_search') }}"
                            class="btn"
                            style="background-color:#474bc2; color:white; border:0; border-radius:4px; font-size:16px; padding: 15px 30px; min-width: 250px; text-align: center; display: inline-block;">
                            Go to Application page
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection