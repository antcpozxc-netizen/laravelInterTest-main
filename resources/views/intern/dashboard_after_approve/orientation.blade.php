@extends('layouts.dashboard_before_approve.internLayout')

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
        background-color: #f8f9fc;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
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

    .agenda-time {
        background-color: #474bc2;
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 14px;
        display: inline-block;
        min-width: 60px;
        text-align: center;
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

        <!-- Main Content -->
        <div class="col-md-8 content" style="margin-left: 20px;">
            <div class="card">
                <br>
                <h4 class="fw-bold">1ST DAY ORIENTATION</h4><br>
                <p>Check List that you should know about internships.</p>
            </div>

            <div class="row mt-4 align-items-start">

                <!-- Left Column -->
                <div class="col-md-8 d-flex flex-column gap-3">
                    <!-- Video Card -->
                    <div class="card p-3 mt-auto" style="background-color:rgb(204, 212, 247); border-radius: 8px;">
                        @foreach ($videos as $video)
                        <div class="mt-3 mt-auto">
                            <h5>{{ $video->title }}</h5>
                            <video width="100%" height="auto" controls>
                                <source src="{{ asset($video->video_url) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                        @endforeach
                    </div>

                    <!-- Rules & Policies Card -->
                    <div class="card p-3 mt-auto" style="background-color: #ffffff; border: 1px solid #d1d1f0; border-radius: 8px; position: relative;">
                        <!-- <a href="{{ url('/intern/home_page_onboard_rules_policies') }}" style="position: absolute; top: 16px; right: 16px; color: #000;">
                            <i class="bi bi-box-arrow-up-right fs-5"></i>
                        </a> -->
                        <div>
                            <h5 class="fw-bold mb-1 text-start">RULES & POLICIES</h5>
                            <p class="mb-0 text-muted" style="font-size: 14px;">Complete Rules & policy after orientation</p>
                        </div>
                    </div>

                    <!-- Button Cards -->
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card p-3 mt-auto" style="background-color: #ffffff; border: 1px solid #d1d1f0; border-radius: 8px; position: relative;">
                                <h5 class="fw-bold mb-0 text-start">MANUAL</h5>
                                <!-- <a href="{{ url('/intern/home_page_onboard_manual') }}" style="position: absolute; top: 16px; right: 16px; color: #000;">
                                    <i class="bi bi-box-arrow-up-right fs-5"></i>
                                </a> -->
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="card p-3 mt-auto" style="background-color: #ffffff; border: 1px solid #d1d1f0; border-radius: 8px; position: relative;">
                                <h5 class="fw-bold mb-0 text-start">TIMESHEET</h5>
                                <!-- <a href="{{ url('/intern/home_page_onboard_time_sheet') }}" style="position: absolute; top: 16px; right: 16px; color: #000;">
                                    <i class="bi bi-box-arrow-up-right fs-5"></i>
                                </a> -->
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="card p-3 mt-auto" style="background-color: #ffffff; border: 1px solid #d1d1f0; border-radius: 8px; position: relative;">
                                <h5 class="fw-bold mb-0 text-start">LEAVE</h5>
                                <!-- <a href="{{ url('/intern/home_page_onboard_leave') }}" style="position: absolute; top: 16px; right: 16px; color: #000;">
                                    <i class="bi bi-box-arrow-up-right fs-5"></i>
                                </a> -->
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="card p-3 mt-auto" style="background-color: #ffffff; border: 1px solid #d1d1f0; border-radius: 8px; position: relative;">
                                <h5 class="fw-bold mb-0 text-start">ASSIGNS TASK</h5>
                                <a href="{{ url('/intern/home_page_onboard_assignment_task') }}" style="position: absolute; top: 16px; right: 16px; color: #000;">
                                    <i class="bi bi-box-arrow-up-right fs-5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-4 d-flex flex-column gap-3">
                    <!-- ORIENTATION VIDEO LIST -->
                    <div class="card p-3 mt-auto" style="border-radius: 8px; background-color: #ffffff; border: 1px solid #d1d1f0;">
                        <h5 class="fw-bold mb-2">ORIENTATION VIDEO</h5>
                        <p class="mb-3" style="font-weight: 600;"><u>Overall</u></p>
                        <ol style="padding-left: 18px; font-size: 14px; color: #333;">
                            <li class="mb-2">Internship confirmation document
                                <ul style="list-style-type: disc; padding-left: 20px;">
                                    <li>University assigned internship</li>
                                    <li>Voluntary in internships</li>
                                </ul>
                            </li>
                            <li class="mb-2">Submission of internship assessment documents
                                <ul style="list-style-type: disc; padding-left: 20px;">
                                    <li>Online</li>
                                    <li>Office</li>
                                    <li>Send by post</li>
                                </ul>
                            </li>
                            <li class="mb-2">Complete Rules &amp; policy after orientation</li>
                            <li class="mb-2">Write feedback after one week of internship
                                <ul style="list-style-type: disc; padding-left: 20px;">
                                    <li>What you get from a one-week internship?</li>
                                    <li>In what areas have they developed their skills?</li>
                                    <li>To what extent the internship is as expected?</li>
                                </ul>
                            </li>
                            <li class="mb-2">Reimbursement of expenses from the company</li>
                            <li class="mb-2">Make a testimonial video after the internship ends
                                <ul style="list-style-type: disc; padding-left: 20px;">
                                    <li>Feelings about internships</li>
                                    <li>What do you get from your internship</li>
                                    <li>Problems encountered, problem solving and others</li>
                                </ul>
                            </li>
                        </ol>
                    </div>

                    <!-- Upload Form Section -->
                    <div class="card p-3" style="border-radius: 8px; background-color: #ffffff; border: 1px solid #d1d1f0;">
                        <h5 class="fw-bold mb-3">Upload New Orientation Video</h5>

                        @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('intern.orientation.upload') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Video Title</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="2"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Video File (.mp4)</label>
                                <input type="file" name="video_file" class="form-control" accept="video/mp4" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Upload</button>
                        </form>
                    </div>


                </div>

            </div>



        </div>
    </div>

</div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const notificationBadge = document.querySelector('.notification-badge');
        const notificationDropdown = document.querySelector('.notification-menu');

        // Simulate notifications
        const notifications = [{
                title: "Welcome onboard for UX/UI Designer Trainee on Nov 25, 2024",
                time: "6 minutes ago",
            },
            {
                title: "Your internship application has been successfully completed",
                time: "5 days ago",
            },
        ];

        // Update badge count
        notificationBadge.textContent = notifications.length;

        // Add the heading dynamically
        const notificationHeading = `
    <li class="dropdown-header fw-bold py-2">
      Notifications
    </li>
    <li><hr class="dropdown-divider"></li>
  `;

        // Populate notification items dynamically
        const notificationList = notifications.map(
            (notif) => `
    <li class="notification-item px-3 py-2 position-relative">
      <button class="btn btn-link position-absolute end-0 text-decoration-none p-0" style="top:15px;">
        <i class="bi bi-three-dots-vertical"></i>
      </button>
      <p class="fw-bold mb-1">${notif.title}</p>
      <small class="text-muted d-block mb-1">${notif.time}</small>
      <button class="btn text-decoration-none">Read more</button>
      <hr class="dropdown-divider">
    </li>`
        ).join("");

        // Set the dropdown content with heading and notifications
        notificationDropdown.innerHTML = notificationHeading + notificationList;
    });



    document.addEventListener('DOMContentLoaded', function() {
        const menuItems = document.querySelectorAll('.menu-item');
        const welcomeCard = document.querySelector('.card');
        const badge = document.querySelector('.badge');
        const boardCard = document.querySelector('.card.text-center');

        menuItems.forEach(item => {
            item.addEventListener('click', () => {
                // Remove active class and reset icon color for all menu items
                menuItems.forEach(menu => {
                    menu.classList.remove('active');
                    const icon = menu.querySelector('i');
                    if (icon) {
                        icon.style.color = 'black'; // Reset icon color
                    }
                });

                // Add active class to the clicked menu item
                item.classList.add('active');
                const icon = item.querySelector('i');
                if (icon) {
                    icon.style.color = 'white'; // Change icon color to white
                }



                // Change badge text to "Intern"
                badge.textContent = 'Intern';

                // Update the board card appearance
                boardCard.classList.add('my-board-centered', 'board-card-updated');

            });
        });
    });
</script>