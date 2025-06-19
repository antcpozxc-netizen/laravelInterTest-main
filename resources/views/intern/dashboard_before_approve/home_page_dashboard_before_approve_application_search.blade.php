@extends('layouts.dashboard_before_approve.internLayout')

@section('styles')
<style>
  body {
    background-color: #ffffff;
    font-family: Arial, sans-serif;
  }
  .card-image {
    width: 100%;
    height: 100%;
    /* Ensure the image stretches to the full height */
    object-fit: cover;
    /* Maintain aspect ratio while filling the container */
  }

  .content-section {
    height: 100%;
    /* Ensure the section stretches to the full height */
  }

  .content-box,
  .date-container,
  .type-box {
    height: 100%;
    /* Ensure all content boxes stretch to the full height */
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    /* Align content at the top */
    align-items: flex-start;
    padding: 15px;
    margin: 0;
    /* Remove any default margins */
  }

  .content-box {
    padding: 15px 0;
  }

  .date-container {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 0;
    /* Remove padding to align with other sections */
  }

  .date-box,
  .type-box {
    background-color: #d1d1f0;
    padding: 15px;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    width: 100%;
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    margin: 0;
    /* Remove any margins */
  }

  .date-box {
    flex: 1;
    /* Ensure each date box takes equal space */
    margin-bottom: 10px;
  }

  .date-box:last-child {
    margin-bottom: 0;
  }

  .type-box {
    flex: 1;
    /* Ensure the type-box stretches to the full height */
    justify-content: center;
    /* Center the content vertically */
  }

  .date-box p,
  .type-box p {
    margin: 0;
  }

  .type-box img {
    width: 24px;
    height: 24px;
    margin-bottom: 5px;
  }

  .card-title {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 8px;
    margin-top: 0;
    /* Ensure no extra margin at the top */
  }

  .card-text {
    font-size: 20px;
    margin-bottom: 8px;
    margin-top: 0;
    /* Ensure no extra margin at the top */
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



  /* .card {
    border: none;
    border-radius: 4px;
    background-color: #eef3fb;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    padding: 20px;
    margin-bottom: 20px;
  } */

  /* .card .btn {
    background-color: #474BC2;
    color: #FFFFFF;
    font-weight: bold;
    border: none;
    border-radius: 4px;
    padding: 10px 20px;
    width: 150px;
    height: 50px;
  } */

  /* .card .btn:hover {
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
  } */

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

  /* application search*/
  .container .headingtext {
    text-align: center;
  }

  .search-container {
    background-color: #f8f9fa;
    border-radius: 10px;
    padding: 40px 20px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    width: auto;
    margin: auto;
  }

  .input-group {
    justify-content: center;
  }

  .app-id-input {
    width: 40px;
    height: 40px;
    text-align: center;
    margin-right: 5px;
    border-radius: 5px;
    border: 1px solid black;
    background-color: white;
    transition: border-color .15s ease-in-out;
    display: inline-block;
  }

  .app-id-input:last-child {
    margin-right: 0;
  }

  .app-id-input:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
  }

  .app-search-button {
    width: 100px;
    padding: 10px 0;
    margin-top: 10px;
    background-color: #474bc2;

    box-shadow: none;
  }

  .app-search-button:hover {
    background-color: #0056b3;
    border-color: #004085;
  }

  .internship-details .btn {
    margin: 0 5px;
  }

  .internship-details .card {
    background-color: #f8f9fa;
    border: none;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  .internship-details .card-body {
    padding: 20px;
    line-height: 1.6;
    color: #333;
  }

  .status-buttons button {
    margin-bottom: 5px;
  }

  .statuscontainer {
    max-width: auto;
    margin: auto;
    background-color: #f8f9fa;
    padding: 20px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  .status-buttons {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
  }

  .btn {
    padding: 10px 15px;
  }

  .card {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    overflow: hidden;
  }

  .card-body {
    /* display: flex; */
    /* flex-wrap: wrap; */
    align-items: center;
    justify-content: space-between;
    padding: 20px;
  }


  .card-image {
    height: 100%;
    object-fit: cover;
  }

  .hr {
    margin-top: 10px;
    margin-bottom: 10px;
    border-top: 1px solid #eee;
  }



  .date-box,
  .type-box {
    background-color: #f4f4f9;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 10px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    width: 100%;
    text-align: center;
  }

  .date-details p {
    margin-bottom: 5px;
  }

  .type-title {
    font-size: 24px;
    margin-bottom: 0;
  }

  .type-text {
    font-size: 16px;
    margin-top: 5px;
  }

  .card-title {
    font-size: 1.2rem;
    margin-bottom: 5px;
  }

  .card-title,
  .card-text {
    margin-bottom: 4px;
  }

  .card-body p {
    font-size: 0.9rem;
    margin-bottom: 5px;

  }

  .btn-primary,
  .btn-success,
  .btn-danger {
    color: #fff;
  }

  .btn-primary {
    background-color: #007bff;
  }

  .btn-success {
    background-color: #28a745;
  }

  .btn-danger {
    background-color: #dc3545;
  }

  .card {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    overflow: hidden;
  }

  .col-md-3 {
    flex: 1 1 20%;
    margin: 10px;
    min-width: 160px;
    border-radius: 5px;
  }

  .date-box,
  .type-box {
    background-color: #f4f4f9;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 10px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    width: 100%;
    text-align: center;
  }

  .card-image {
    width: 100%;
    height: auto;
    object-fit: cover;
  }

  .date-box,
  .type-box {
    background-color: #f4f4f9;
    padding: 10px 15px;
    border-radius: 5px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  }

  .card-title {
    font-size: 16px;
    font-weight: bold;
  }

  .card-text {
    font-size: 14px;
  }

  .hr {
    border-top: 1px solid #ddd;
    margin: 8px 0;
  }

  .type-box {
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .bi-suitcase-lg {
    font-size: 24px;
    color: #6c757d;
  }

  a {
    text-decoration: none;
  }

  .image-container {
    position: relative;
    height: 100%;
    /* Ensure the container stretches to the full height */
    display: flex;
    flex-direction: column;
  }

  .card-image {
    width: 100%;
    height: 100%;
    /* Ensure the image stretches to the full height */
    object-fit: cover;
    /* Maintain aspect ratio while filling the container */
  }

  .content-section {
    height: 100%;
    /* Ensure the section stretches to the full height */
  }




  @media (max-width: 992px) {

    /* Adjusts when the screen size is below 992px */
    .card-body {
      flex-direction: column;
      /* Stacks the columns vertically on smaller screens */
    }

    .col-md-3 {
      flex: 1 1 100%;
      /* Takes full width on smaller screens */
    }

    .date-box,
    .type-box {
      margin-bottom: 10px;
      /* Ensures spacing between boxes on smaller screens */
    }
  }

  @media (max-width: 1196px) {
    .card-body {
      justify-content: space-around;
      /* Adjusts spacing for medium screens */
    }

    .col-md-3 {
      flex: 1 1 22%;
      /* Slightly more width per column at this breakpoint */
    }
  }



  /* application search */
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
    <div class="col-md-9 content" style="text-align:center;">
      <div class="container my-5">
        <h5 class="mb-4 headingtext" style="font-size:48px;" data-translate="YOUR APPLICATION">YOUR APPLICATION</h5>
        <div class="search-container text-center" style="background-color:#f3f5fc;">
          <p style="font-size:32px;" data-translate="ENTER YOUR APPLICATION ID">ENTER YOUR APPLICATION ID</p>
          <form id="appSearchForm" method="GET" action="{{ route('intern.dashboard.before_approve.application_search') }}">
            <input type="hidden" name="application_id" id="application_id">

            <div class="d-flex justify-content-center mb-3 application-id">
              @for ($i = 0; $i < 9; $i++)
                <input type="text" maxlength="1" class="form-control app-id-input mx-1 text-center"
                style="width:40px; font-size:24px;" oninput="moveNext(this, {{ $i }})">
                @endfor
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-primary app-search-button"
                style="background-color:#474bc2;" data-translate="Search">
                Search
              </button>
            </div>
          </form>
        </div>
      </div>
      <div class="container internship-details mt-3">
        <h4 class="text-start mb-4 text-2xl font-bold" data-translate="APPLICATION INTERNSHIP">APPLICATION INTERNSHIP</h4>

        <div class="status-buttons flex flex-wrap gap-2 mb-3">

          @php
          $statusOptions = [
          'pending' => 'Pending',
          'request_application' => 'Request Internship Application',
          'request_document' => 'Request Internship Document',
          'acceptance_terms' => 'Acceptance Terms',
          'success' => 'Success',
          'reject' => 'Fail',
          ];
          @endphp

          @foreach ($statusOptions as $key => $label)
          <button
            class="btn mx-2"
            style="
                background-color: {{ isset($application) && $application->status === $key ? '#b1bbe7' : '#fff' }};
                color: #000; 
                border: {{ isset($application) && $application->status === $key ? '0' : '1px solid black' }};
                border-radius: 4px; 
                font-size: 20px;">
            {{ $label }}
          </button>
          @endforeach
        </div>
        @if ($application)
        <a href="{{ route('intern.view-auth_status', ['status' => $application->status, 'id' => $application->application_id]) }}">
          <div class="card" style="border: 2px solid #d1d1f0; box-shadow: 0 0 8px rgba(0, 0, 0, 0.08); border-radius: 10px;">
            <div class="card-body" style="min-height:280px;">
              <div class=" row align-items-center justify-content-between">

                <!-- ✅ รูปและสถานะ -->
                <div class="col-md-3 image-container" style="position: relative;">
                  <img src="{{ asset('assets/img/status.png') }}"
                    alt="Profile"
                    style="width:250px; height:200px; object-fit:cover; border-radius:4px;">

                  <div class="pending-button" style="position: absolute; top:10px; left:10px;">
                    <button class="btn btn-pending"
                      style="background-color:#b1bbe7; color:#000; border:0; border-radius:4px; font-size:16px; padding:6px 12px;">
                      {{ ucfirst($application->status) }}
                    </button>
                  </div>
                </div>

                <!-- ✅ ชื่อโปรแกรม + ID -->
                <div class="col-md-3 text-start d-flex flex-column justify-content-between" style="height: 200px;">
                  <h6 class="card-title" style="font-size:24px;">
                    {{ $application->program->title }}
                  </h6>
                  <p class="card-text" style="font-size:20px;">
                    <i class="bi bi-geo-alt"></i> 287 Si Lom Rd, Liberty Square Building
                  </p>
                  <hr>
                  <p>
                    <strong style="font-size:24px;">Application ID:</strong>
                    <span style="font-size:20px;">{{ $application->application_id }}</span>
                  </p>
                </div>

                <!-- ✅ Start/End Date -->
                <div class="col-md-3 d-flex flex-column justify-content-between" style="height: 200px;">
                  <div class="p-2" style="background-color:#d1d1f0; border-radius:5px;">
                    <p style="font-size:20px;"><strong>Start date:</strong></p>
                    <p style="font-size:16px;">
                      {{ \Carbon\Carbon::parse($application->start_date)->format('D, d M Y') }}
                    </p>
                  </div>
                  <div class="p-2" style="background-color:#d1d1f0; border-radius:5px;">
                    <p style="font-size:20px;"><strong>End date:</strong></p>
                    <p style="font-size:16px;">
                      {{ \Carbon\Carbon::parse($application->end_date)->format('D, d M Y') }}
                    </p>
                  </div>
                </div>

                <!-- ✅ Internship Type -->
                <div class="col-md-2" style="width:200px;height:200px;">
                  <div class="type-box h-100" style="background-color:#d1d1f0; position: relative;">
                    <img src="{{ asset('assets/icon/' . $application->internship_type . '.png') }}"
                      alt="" style="width:24px;height:24px; position: absolute; top:15px;right:15px;">
                    <p style="font-size:20px; font-weight:bold; position:absolute; left:13px; bottom:14px;">
                      {{ ucfirst($application->internship_type) }}
                    </p>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </a>
        @elseif(request()->has('application_id'))
        <div class="text-center text-danger mt-4">
          <strong>No application found with ID {{ request('application_id') }}</strong>
        </div>
        @endif

      </div>
    </div>
  </div>
</div>
@endsection


<script type="text/javascript">
  document.addEventListener("DOMContentLoaded", function() {
    const appIdInputs = document.querySelectorAll('.app-id-input');
    const searchButton = document.querySelector('.app-search-button');

    // รวมค่า Application ID
    function getAppId() {
      return Array.from(appIdInputs).map(input => input.value).join('');
    }

    // Autofocus ต่อไปเมื่อพิมพ์, ถอยกลับเมื่อ backspace
    appIdInputs.forEach((input, index, array) => {
      input.addEventListener('keyup', function(event) {
        if (this.value.length === 1 && index !== array.length - 1) {
          array[index + 1].focus();
        } else if (event.key === "Backspace" && index !== 0 && this.value === "") {
          array[index - 1].focus();
        }
      });
    });

    // เมื่อกด Search → รวม ID → ใส่ใน hidden → ส่ง form
    searchButton.addEventListener('click', function() {
      const appId = getAppId();
      document.getElementById('application_id').value = appId;
      document.getElementById('appSearchForm').submit();
    });
  });
</script>
