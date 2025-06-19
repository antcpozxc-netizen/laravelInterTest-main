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

  .content {
    padding: 20px;
  }

  .card {
    border: none;
    border-radius: 4px;
    background-color: #eef3fb;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    padding: 30px;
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
</style>
@endsection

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

@section('content')

<!-- Navbar -->
@include('layouts.dashboard_before_approve.navbar')

<!-- Main Container -->
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 sidebar" style="position: relative; top: -60px; left: 30px; z-index: 1; margin-top: 50px; margin-right: 20px;">
      <i class="bi bi-list" style="font-size:25px;"></i><a class="navbar-brand" style="font-size:30px;" href="#">INTERNPLUS</a>
      <hr />
      <a href="#" class="menu-item">
        <i class="fa-regular fa-clipboard"></i> Assignments Task
      </a>
      <a href="#" class="menu-item">
        <i class="fa-regular fa-calendar"></i>Timesheet
      </a>
      <a href="#" class="menu-item">
        <i class="fa-solid fa-phone-slash"></i> Leave
      </a>
      <a href="#" class="menu-item">
        <i class="fa-regular fa-file-lines"></i> Report
      </a>
      <a href="#" class="menu-item">
        <i class="fa-regular fa-user"></i> Supervisor
      </a>
      <a href="#" class="menu-item">
        <i class="bi bi-shield"></i>Rules & Policies
      </a>
      <a href="#" class="menu-item">
        <i class="bi bi-archive"></i> Offboard
      </a>
      <a href="#" class="menu-item">
        <i class="bi bi-book"></i> Manual
      </a>
      <div class="mt-3">
        <small class="text-left">InternPlus @ 2024. All rights reserved.</small>
        <br>
        <small class="text-left">Terms of Use</small>
      </div>

      <div class="profile-card d-flex align-items-center mt-3" style="background-color: #D1D1F0; padding: 10px; border-radius: 10px; gap: 15px;">
        <label for="profileUpload" class="profile-upload-label mb-0">
          <img id="profileImage"
            src="{{ $avatarUrl }}"
            alt="Profile"
            class="profile-photo"
            style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;" />
        </label>
        <div class="d-flex flex-column flex-grow-1">
          <p class="mb-0 fw-bold" style="font-size: 16px;">{{ $fullName }}</p>
          <span class="badge text-black" style="width: fit-content; border-radius:4px; background-color:#B1BBE7;">Candidate</span>
        </div>
        <form method="POST" action="{{ route('intern.logout') }}" style="display: inline;">
          @csrf
          <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;">
            <i class="bi bi-box-arrow-right action-icon" style="font-size: 24px; color: #333;"></i>
          </button>
        </form>
      </div>

    </div>

    <!-- Main Content -->
    <div class="col-md-8 content" style="margin-left: 20px;">
      <div id="welcome-card" class="card">
        <h3 class="fw-bold">WELCOME {{ strtoupper($intern->first_name) }}</h3>
        <p>Internship application system by Vanness Plus Consulting Co., Ltd.</p>
        <!-- <button class="btn">Apply Now</button> -->
        <a href="{{ url('intern/home_page_dashboard_before_approve_program') }}"
          class="btn btn-dark btn-lg mt-3"
          style="background-color: #474bc2; color: white;"
          onmouseover="this.style.backgroundColor='#6C77D9'"
          onmouseout="this.style.backgroundColor='#474bc2'"
          data-translate="Apply Now">
          Apply Now
        </a>
      </div>

      <div class="card text-center">
        <h4 class="text-start" style="font-weight: bold;">MY BOARD</h4>
        <div class="status-description text-center" style="display: grid; place-items: center;">
          <img src="{{ asset('assets/img/safe-icon.png') }}" style="width:150px;" alt="">
          <h1 class="fw-bold" style="font-size:32px;">You haven't been approved yet.</h1>
          <p>You must be approved as a company intern to <br /> access the information.</p>
          <button class="btn" style="width:200px; display:none;">
            <a href="{{url('intern/home_page_dashboard_before_approve')}}" style="text-decoration:none;color:white;">Go to homepage</a>
          </button>
        </div>
      </div>

    </div>

  </div>

</div>
@endsection

<script>
  window.onload = function() {
    const menuItems = document.querySelectorAll('.menu-item');
    const welcomeCard = document.getElementById('welcome-card');
    const badge = document.querySelector('.badge');
    const boardCard = document.querySelector('.card.text-center');
    const countBadge = document.getElementById('notification-count');

    // ✅ ล้าง hash ออกจาก URL
    if (window.location.hash) {
      history.replaceState("", document.title, window.location.pathname + window.location.search);
    }

    // ✅ โหลดจำนวน Notification
    if (countBadge) {
      fetch("/intern/notifications")
        .then(response => response.json())
        .then(data => {
          const unreadCount = data.filter(n => n.read_at === null).length;
          countBadge.textContent = unreadCount;
          countBadge.style.display = unreadCount > 0 ? 'inline-block' : 'none';
        });
    }

    // ✅ เมนู Sidebar
    menuItems.forEach(item => {
      item.addEventListener('click', () => {
        // if (!item.classList.contains('active')) {
        //   if (badge) badge.textContent = 'Intern';
        // }

        menuItems.forEach(menu => {
          menu.classList.remove('active');
          const icon = menu.querySelector('i');
          if (icon) icon.style.color = 'black';
        });

        item.classList.add('active');
        const icon = item.querySelector('i');
        if (icon) icon.style.color = 'white';

        if (welcomeCard) welcomeCard.style.display = 'none';

        if (boardCard) {
          boardCard.classList.add('my-board-centered', 'board-card-updated');
          boardCard.style.border = 'none';
          const heading = boardCard.querySelector('h4');
          const button = boardCard.querySelector('button');
          if (heading) heading.style.display = 'none';
          if (button) button.style.display = 'block';
        }
      });
    });
  };
</script>