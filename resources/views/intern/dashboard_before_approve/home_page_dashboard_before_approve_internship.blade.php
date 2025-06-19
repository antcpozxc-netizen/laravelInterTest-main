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

      @if(session('success_application'))
      <!-- Success Message Card -->
      <div class="container">
      <div class="card mx-auto" style="max-width: 600px; background-color:#f8f8f8;border: 1px solid #B1BBE7;">
          <div class="card-body text-center">
            <img src="{{ asset('assets/img/application_success.png') }}"
              alt="Success Image"
              class="img-fluid mb-3"
              style="max-height: 200px;">
            <h1 class="card-title" style="font-size:32px;" data-translate="APPLICATION SUCCESSFUL">APPLICATION SUCCESSFUL</h1>
            <p class="card-text" style="font-size:16px;">
              <span data-translate="We have received your application! ">We have received your application! </span><br />
              <span data-translate="Please wait to proceed to the next step in a few days">Please wait to proceed to the next step in a few days </span><br />
              <span data-translate="and your application ID is">and your application ID is</span>
            </p>
            <h1 class="mb-4" id="applicationId" style="font-weight: bold; font-size:48px;">
              {{ session('success_application') }}
            </h1>
            <a href="{{ url('intern/application_search') }}" class="btn btn-dark"
              style="background-color:#474bc2;color:white; border:0; border-radius:4px; font-size:16px;"
              data-translate="Go to your internship">
              Go to Application page
            </a>
          </div>
        </div>
      </div>
      @else
      <!-- Form ที่คุณมีอยู่เดิม -->
      <div class="container mt-4">
        <div class="row">
          <div class="col-md-8">
            <span class="badge" style="background-color:#d1d1f0; color:black;">
              {{ $program->category ?? '-' }}
            </span>
            <span class="ms-2 badge" style="background-color:#b1bbe7; color:black;">
              {{ $program->total_positions ?? '-' }} positions
            </span>
            <h1 class="fw-bold mt-2" style="font-size:48px;">
              {{ $program->title ?? 'Unknown Title' }}
            </h1>
            <p class="text-muted" style="color:#000;font-size:20px;"><i class="bi bi-geo-alt"></i>287 Si Lom Rd, Liberty Square Building</p>
          </div>
          <div class="col-md-4 text-end">
            <button class="btn btn-dark" onclick="history.back()" style="background-color:#b1bbe7; color:black; border:0;"><i class="bi bi-arrow-left"></i><span data-translate="Back"> Back</span></button>
            <button class="btn btn-dark ms-2" style="background-color:#474bc2; color:white; border:0;"><i class="bi bi-download"></i></button>
          </div>
        </div>

        <div class="row">
          <div class="col-md-8">
            <p style="font-size:24px;" data-translate="Hi, Vanness Plus consulting Co., Ltd. is now recruiting interns. Internships can be done in both Work from home, On-site, and Hybrid with allowances. The office is located at Liberty Square Building, near BTS Sala Daeng/MRT Silom.">Hi, Vanness Plus consulting Co., Ltd. is now recruiting interns. Internships can be done in both Work from home, On-site, and Hybrid with allowances. The office is located at Liberty Square Building, near BTS Sala Daeng/MRT Silom.</p>
          </div>
        </div>
        <hr />
      </div>
      <div class="container mt-4">
        <div class="row">
          <div class="col-md-12">
            <form action="{{ route('intern.application-auth.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="program_id" value="{{ $program->id }}">
              <div class="d-flex gap-3 flex-wrap flex-md-nowrap" style="overflow-x: auto">
                <div class="flex-fill" style="min-width: 360px">
                  <div class="mb-3">
                    <label for="firstName" class="form-label" data-translate="FIRST NAME">FIRST NAME</label>
                    <input type="text" class="form-control internship" id="firstName" name="first_name" required>
                  </div>
                  <div class="mb-3">
                    <label for="lastName" class="form-label" data-translate="LAST NAME">LAST NAME</label>
                    <input type="text" class="form-control internship" id="lastName" name="last_name" required>
                  </div>
                  <div class="mb-3">
                    <label for="email" class="form-label" data-translate="EMAIL ADDRESS">EMAIL ADDRESS</label>
                    <input type="email" class="form-control internship" id="email" name="email" required>
                  </div>
                  <div class="mb-3">
                    <label for="phone" class="form-label" data-translate="PHONE NUMBER">PHONE NUMBER</label>
                    <input type="tel" class="form-control internship" id="phone" name="phone_number" required>
                  </div>
                  <p class="mb-2" style="font-size:30px;" data-translate="YOUR CV/RESUME">YOUR CV/RESUME</p>
                  <div class="input-group mb-3" onclick="document.getElementById('cvFileInput').click();">
                    <label class="input-group-text" for="cvFileInput">
                      <i class="bi bi-file-earmark" style="color:white;"></i>
                    </label>
                    <input type="text" class="form-control internship" style="border-left:none; border-radius:0 4px 4px 0;" placeholder="Select the file to upload" readonly>
                    <input type="file" id="cvFileInput" class="form-control internship d-none" accept=".pdf" name="resume_file" required>
                  </div>
                  <p class="mt-0 text-muted" style="font-size:12px;">*Supports size up to 10 MB</p>

                  <p class="mb-2" style="font-size:30px;" data-translate="YOUR PORTFOLIO">YOUR PORTFOLIO</p>
                  <div class="input-group mb-3" onclick="document.getElementById('portfolioFileInput').click();">
                    <label class="input-group-text" for="portfolioFileInput">
                      <i class="bi bi-file-earmark" style="color:white;"></i>
                    </label>
                    <input type="text" class="form-control internship" style="border-left:none; border-radius:0 4px 4px 0;" placeholder="Select the file to upload" readonly>
                    <input type="file" id="portfolioFileInput" class="form-control internship d-none" name="portfolio_file" accept=".pdf">
                  </div>
                  <p class="mt-0 text-muted" style="font-size:12px;">*Supports size up to 10 MB</p>
                </div>

                <div class="flex-fill" style="min-width: 360px">
                  <div class="mb-3">
                    <label for="startDate" class="form-label" data-translate="INTERNSHIP PERIOD">INTERNSHIP PERIOD</label>
                    <input type="hidden" name="start_date" id="startDateInput">
                    <input type="hidden" name="end_date" id="endDateInput">
                    <div class="calendar-container">
                      <div class="calendar-header">
                        <div>
                          <span class="month-name" id="monthName"></span>
                          <select id="yearSelect" class="year-select"></select>
                        </div>
                        <div class="nav-buttons">
                          <button id="prevMonth"><i class="fa-solid fa-less-than"></i></button>
                          <button id="nextMonth"><i class="fa-solid fa-greater-than"></i></button>
                        </div>
                      </div>
                      <div class="day-names">
                        <div>Sun</div>
                        <div>Mon</div>
                        <div>Tue</div>
                        <div>Wed</div>
                        <div>Thu</div>
                        <div>Fri</div>
                        <div>Sat</div>
                      </div>
                      <div class="calendar-dates" id="calendarDates"></div>
                      <div class="date-buttons">
                        <div class="date-button" id="startDateButton">
                          <h5>Start date</h5> Select date
                        </div>
                        <div class="date-button" id="endDateButton">
                          <h5>End date</h5> Select date
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="mb-3">
                    <label class="form-label" data-translate="INTERNSHIP TYPE">INTERNSHIP TYPE</label>
                    <div class="row">
                      <div class="col-md-12 d-flex justify-content-center">
                        <div class="internship-type d-flex align-items-center justify-content-center gap-2">
                          <div class="type-option">
                            <input type="radio" id="onSite" name="internship_type" value="onsite" hidden />
                            <label for="onSite" class="d-block">
                              <div class="text-end">
                                <i class="bi bi-building" style="font-size: 2rem;"></i>
                              </div>
                              <div class="text-start">
                                <p data-translate="On-site">On-site</p>
                              </div>
                            </label>
                          </div>
                          <div class="type-option">
                            <input type="radio" id="workFromHome" name="internship_type" value="remote" hidden />
                            <label for="workFromHome" class="d-block text-center">
                              <div class="text-end mt-3">
                                <i class="bi bi-house" style="font-size: 2rem;"></i>
                              </div>
                              <div class="text-start ml-0">
                                <p data-translate="WORK FROM HOME">WORK FROM HOME</p>
                              </div>
                            </label>
                          </div>
                          <div class="type-option">
                            <input type="radio" id="hybrid" name="internship_type" value="hybrid" hidden />
                            <label for="hybrid" class="d-block text-center">
                              <div class="text-end">
                                <i class="bi bi-briefcase" style="font-size: 2rem;"></i>
                              </div>
                              <div class="text-start ml-0">
                                <p data-translate="Hybrid">Hybrid</p>
                              </div>
                            </label>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="d-flex justify-content-end mt-3">
                    <button type="submit"
                      class="btn btn-dark"
                      style="background-color:#474bc2; color:white;"
                      data-translate="Apply">
                      Apply
                    </button>
                  </div>
                </div>
              </div>
            </form>

          </div>
        </div>
      </div>
      @endif

    </div>

  </div>

</div>
@endsection

@section('script')
<script type="text/javascript">
  // Function to update language and translate all elements
  async function updateLanguage(language) {
    document.getElementById('dropdownLabel').textContent = language.toUpperCase();

    // ✅ Save the selected language in localStorage
    localStorage.setItem('selectedLanguage', language);

    // ✅ Define translations for static text (placeholders, buttons, etc.)
    const translations = {
      'en': {
        'emailPlaceholder': "Enter your email"
      },
      'th': {
        'emailPlaceholder': "ใส่อีเมลของคุณ"
      },
      'my': {
        'emailPlaceholder': "သင့် အီးမဲလ်ကို ရိုက်ထည့်ပါ"
      }
    };

    // ✅ Update placeholders
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
      searchInput.setAttribute("placeholder", translations[language]?.searchPlaceholder || translations['en'].searchPlaceholder);
    }

    const emailInput = document.getElementById('email');
    if (emailInput) {
      emailInput.setAttribute("placeholder", translations[language]?.emailPlaceholder || translations['en'].emailPlaceholder);
    }

    // ✅ Update text content using predefined translations or Google Translate API
    const elementsToTranslate = document.querySelectorAll('[data-translate]');
    for (const element of elementsToTranslate) {
      const key = element.getAttribute('data-translate');

      if (translations[language][key]) {
        element.innerText = translations[language][key];
      } else {
        // Use Google Translate API if predefined translation is unavailable
        const translatedText = await translateText(key, language);
        element.innerText = translatedText;
      }
    }
  }

  // ✅ Function to translate text using Google Translate API
  async function translateText(text, targetLanguage) {
    try {
      const response = await fetch(
        `https://translate.googleapis.com/translate_a/single?client=gtx&sl=auto&tl=${targetLanguage}&dt=t&q=${encodeURIComponent(text)}`
      );
      const data = await response.json();
      return data[0][0][0]; // Extract the translated text
    } catch (error) {
      console.error('Translation error:', error);
      return text; // Fallback to the original text if translation fails
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    // Function to get URL parameters
    function getQueryParam(param) {
      const urlParams = new URLSearchParams(window.location.search);
      return decodeURIComponent(urlParams.get(param)) || ""; // Decode the URL parameter
    }

    // Get values from URL parameters
    const jobTitle = getQueryParam('title');
    const jobCategory = getQueryParam('category');
    const jobPositions = getQueryParam('positions');

    // Update the job details on the page
    if (jobTitle) {
      document.getElementById('job-title').textContent = jobTitle;
    }
    if (jobCategory) {
      document.getElementById('job-category').textContent = jobCategory;
    }
    if (jobPositions) {
      document.getElementById('job-positions').textContent = `${jobPositions} positions`;
    }
  });

  document.addEventListener('DOMContentLoaded', function() {
    const cvFileInput = document.getElementById('cvFileInput');
    cvFileInput.addEventListener('change', function() {
      const cvTextInput = cvFileInput.previousElementSibling;
      if (this.files.length > 0) {
        cvTextInput.value = this.files[0].name;
      } else {
        cvTextInput.value = "Select the file to upload";
      }
    });


    const portfolioFileInput = document.getElementById('portfolioFileInput');
    portfolioFileInput.addEventListener('change', function() {
      const portfolioTextInput = portfolioFileInput.previousElementSibling;
      if (this.files.length > 0) {
        portfolioTextInput.value = this.files[0].name;
      } else {
        portfolioTextInput.value = "Select the file to upload";
      }
    });
  });


  document.querySelectorAll('.internship-type .type-option input[type="radio"]').forEach(input => {
    input.addEventListener('change', function() {
      document.querySelectorAll('.type-option').forEach(option => {
        option.classList.remove('active');
      });

      if (this.checked) {
        this.closest('.type-option').classList.add('active');
      }
    });
  });


  document.querySelector("form").addEventListener("submit", function(e) {
    const start = document.getElementById("startDateInput").value;
    const end = document.getElementById("endDateInput").value;

    if (start && end && new Date(start) > new Date(end)) {
      e.preventDefault(); // ❌ ยกเลิกการส่งฟอร์ม
      alert("Start date must be earlier than or equal to End date.");
    }
  });




  // date picker chart 
  document.addEventListener("DOMContentLoaded", () => {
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
    let activeButton = null; // Tracks whether Start or End button is active
    let startDate = null;
    let endDate = null;

    // Populate year dropdown
    function populateYears() {
      for (let i = currentYear - 50; i <= currentYear + 50; i++) {
        const option = document.createElement("option");
        option.value = i;
        option.textContent = i;
        if (i === currentYear) option.selected = true;
        yearSelect.appendChild(option);
      }
    }

    // Update calendar
    function updateCalendar() {
      monthName.textContent = new Date(currentYear, currentMonth).toLocaleString("default", {
        month: "long",
      });
      renderDates(currentYear, currentMonth);
    }

    // Render dates
    function renderDates(year, month) {
      const firstDay = new Date(year, month, 1).getDay();
      const daysInMonth = new Date(year, month + 1, 0).getDate();

      calendarDates.innerHTML = "";

      // Add empty divs for days before the first day of the month
      for (let i = 0; i < firstDay; i++) {
        const emptyDiv = document.createElement("div");
        calendarDates.appendChild(emptyDiv);
      }

      for (let i = 1; i <= daysInMonth; i++) {
        const dateDiv = document.createElement("div");
        dateDiv.textContent = i;

        // Format the date correctly: "Mon, 23 Nov 2024"
        const selectedDateObj = new Date(year, month, i);
        const formattedDate = selectedDateObj.toLocaleDateString("en-GB", {
          weekday: "short",
          day: "2-digit",
          month: "short",
          year: "numeric"
        }).replace(/^(\w{3}) (\d{2}) (\w{3}) (\d{4})$/, "$1, $2 $3 $4"); // Adds comma

        // Remove previous styles
        dateDiv.classList.remove("selected", "in-range");

        // Highlight Start Date
        if (startDate === formattedDate) {
          dateDiv.classList.add("selected");
        }

        // Highlight End Date
        if (endDate === formattedDate) {
          dateDiv.classList.add("selected");
        }

        // Highlight dates between Start and End
        if (startDate && endDate && new Date(startDate) < selectedDateObj && selectedDateObj < new Date(endDate)) {
          dateDiv.classList.add("in-range");
        }

        // Click event to update Start or End Date
        dateDiv.addEventListener("click", () => {
          if (activeButton === "start") {
            startDate = formattedDate;
            startDateButton.innerHTML = `<h5>Start date</h5> ${startDate}`;
            startDateButton.classList.add("selected");
            document.getElementById("startDateInput").value = selectedDateObj.toISOString().split("T")[0]; // ✅ set hidden input
          } else if (activeButton === "end") {
            if (startDate && selectedDateObj < new Date(startDate)) {
              alert("End date cannot be earlier than Start date!");
              return;
            }
            endDate = formattedDate;
            endDateButton.innerHTML = `<h5>End date</h5> ${endDate}`;
            endDateButton.classList.add("selected");
            document.getElementById("endDateInput").value = selectedDateObj.toISOString().split("T")[0]; // ✅ set hidden input
          }
          updateCalendar();
        });


        calendarDates.appendChild(dateDiv);
      }


    }

    // Event listeners for navigation
    prevMonth.addEventListener("click", () => {
      currentMonth -= 1;
      if (currentMonth < 0) {
        currentMonth = 11;
        currentYear -= 1;
      }
      updateCalendar();
    });

    nextMonth.addEventListener("click", () => {
      currentMonth += 1;
      if (currentMonth > 11) {
        currentMonth = 0;
        currentYear += 1;
      }
      updateCalendar();
    });

    // Event listener for year dropdown
    yearSelect.addEventListener("change", (e) => {
      currentYear = parseInt(e.target.value, 10);
      updateCalendar();
    });

    // Event listeners for Start and End Date Buttons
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

    // Event listeners for navigation
    prevMonth.addEventListener("click", (event) => {
      event.preventDefault(); // Prevent page reload
      currentMonth -= 1;
      if (currentMonth < 0) {
        currentMonth = 11;
        currentYear -= 1;
      }
      updateCalendar();
    });

    nextMonth.addEventListener("click", (event) => {
      event.preventDefault(); // Prevent page reload
      currentMonth += 1;
      if (currentMonth > 11) {
        currentMonth = 0;
        currentYear += 1;
      }
      updateCalendar();
    });

    populateYears();
    updateCalendar();
  });
  // date picker chart 
</script>
@endsection