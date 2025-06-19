@extends('layouts.dashboard_before_approve.internLayout')

@section('styles')
<style>
  body {
    background-color: #ffffff;
    font-family: Arial, sans-serif;
  }

  /* .profile-card {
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
  } */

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
        <h3 class="fw-bold">WELCOME {{ strtoupper($intern->first_name) }}</h3>
        <p>Internship application system by Vanness Plus Consulting Co., Ltd.</p>
        <a href="{{ url('intern/home_page_dashboard_before_approve_program') }}"
          class="btn btn-dark btn-lg mt-3"
          style="background-color: #474bc2; color: white;"
          onmouseover="this.style.backgroundColor='#6C77D9'"
          onmouseout="this.style.backgroundColor='#474bc2'"
          data-translate="Apply Now">
          Apply Now
        </a>
      </div>

      <div class="card my-board-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <h4 class="fw-bold">MY BOARD</h4>
            <p class="fw-bold mb-0" style="font-size: 18px;">Today's Internship Details</p>
            <p class="text-muted mb-0" style="font-size: 14px;">Latest update</p>
          </div>
          <a href="{{ url('intern/onboard') }}">
            <button class="onboard-btn">Onboard</button>
          </a>
        </div>
        <div class="row">
          <!-- Type Card -->
          <div class="col-6 col-md-3">
            <div class="sub-card">
              <div class="icon-circle">
                <img src="{{ asset('assets/icon/suitcase.png') }}" alt="" />
              </div>
              <h6>Type</h6>
              <p class="text-muted mb-0">
                {{ $application->internship_type ?? '-' }}
              </p>
              <small class="text-muted indent-text">
                <span class="bullet-point me-1"></span>
                Last edited on {{ \Carbon\Carbon::parse($application->updated_at)->format('F d, Y') }}
              </small>
            </div>
          </div>

          <!-- Supervisor Card -->
          <div class="col-6 col-md-3">
            <div class="sub-card">
              <div class="container">
                <div class="icon-circle">
                  <img src="../assets/icon/user.png" alt="" />
                </div>
              </div>
              <h6>Supervisor</h6>
              <p class="text-muted mb-0">{{ $supervisor->first_name }} {{ $supervisor->last_name }}</p>
              <small class="text-muted indent-text">
                <span class="bullet-point me-1"></span> Last edited on {{ \Carbon\Carbon::parse($supervisor->updated_at)->format('F d, Y') }}
              </small>
            </div>
          </div>

          <!-- Position Card -->
          <div class="col-6 col-md-3">
            <div class="sub-card">
              <div class="icon-circle">
                <img src="{{ asset('assets/icon/crown.png') }}" alt="" />
              </div>
              <h6>Position</h6>
              <p class="text-muted mb-0">
                {{ $application->program->title ?? '-' }}
              </p>
              <small class="text-muted indent-text">
                <span class="bullet-point me-1"></span>
                Last edited on {{ \Carbon\Carbon::parse($application->updated_at)->format('F d, Y') }}
              </small>
            </div>
          </div>

          <!-- Duration Card -->
          <div class="col-6 col-md-3">
            <div class="sub-card">
              <div class="icon-circle">
                <img src="{{ asset('assets/icon/calendar-time.png') }}" alt="" />
              </div>
              <h6>Duration</h6>
              <p class="text-muted mb-0">
                {{ \Carbon\Carbon::parse($application->start_date)->format('d M Y') }}
                -
                {{ \Carbon\Carbon::parse($application->end_date)->format('d M Y') }}
              </p>
              <small class="text-muted indent-text">
                <span class="bullet-point"></span>
                Last edited on {{ \Carbon\Carbon::parse($application->updated_at)->format('F d, Y') }}
              </small>
            </div>
          </div>
        </div>

      </div>

      <!-- <div id="realtime-box" style="border: 1px solid #ccc; padding: 10px;">
        <strong>Realtime Notifications:</strong>
      </div> -->


    </div>
  </div>

</div>
@endsection

<!-- <script>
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
</script> -->

<!-- @section('script')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    if (typeof Echo === 'undefined') {
      console.error('❌ Laravel Echo ยังไม่โหลด');
    } else {
      console.log('✅ Laravel Echo พร้อมใช้งาน');

      window.Echo = new window.Echo({
        broadcaster: 'pusher',
        key: '{{ config("broadcasting.connections.pusher.key") }}',
        cluster: '{{ config("broadcasting.connections.pusher.options.cluster") }}',
        forceTLS: true,
        encrypted: true,
        enabledTransports: ['ws', 'wss'],
      });

      // ✅ ทดสอบรับ Event
      window.Echo.channel('my-channel')
        .listen('.my-event', function(e) {
          console.log('📡 ได้รับ Event:', e);

          const box = document.getElementById('realtime-box');
          if (box) {
            const div = document.createElement('div');
            div.textContent = '📢 ' + e.message;
            box.prepend(div);
          }
        });
    }
  });
</script>
@endsection -->