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

  .custom-pagination-button {
    background-color: #474BC2;
    border: none;
    border-radius: 4px;
    width: 50px;
    height: 50px;
    color: white;
  }

  .pagination-custom {
    background-color: #474bc2;
    color: white;
    padding: 6px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
    margin: 0 4px;
    transition: background-color 0.2s;
  }

  .pagination-custom:hover {
    background-color: #5a5ed1;
    color: white;
  }

  .pagination-custom.active {
    background-color: #B1BBE7;
    cursor: default;
  }

  .btn-category {
    background-color: #7986cb;
    color: white;
    border: 1px solid #7986cb;
    border-radius: 6px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    padding: 8px 16px;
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
      <section class="program-page bg-white py-5">
        <div class="container">
          <h2 class="text-center fw-bold mb-4" style="font-size:48px;" data-translate="INTERNSHIP PROGRAM">INTERNSHIP PROGRAM</h2>
          <p class="text-center" style="font-size:24px;" data-translate="Shape the Future with a Paid Internship at Vanness Plus Consulting Co. Ltd in Thailand!">Shape the Future with a Paid Internship at Vanness Plus Consulting Co. Ltd in Thailand!</p>
          <div class="stats d-flex justify-content-center my-4">
            <div class="me-5 text-center"><strong>{{ $totalPrograms }}</strong><br />internship programs</div>
            <div class="me-5 text-center"><strong>{{ $totalPositions }}</strong><br />positions available</div>
            <div class="text-center"><strong>{{ $totalCategories }}</strong><br />job categories</div>
          </div>

          <div class="search-box text-center mb-5">
            <div class="input-group" id="input-search" style="width: 60%; margin: auto;">
              <input
                type="text"
                id="searchInput"
                class="form-control"
                style="border:none; box-shadow:0px 2px 2px rgba(0,0,0,0.1); background-color:#f3f5fc;"
                placeholder="Enter the program you are interested in..."
                value="{{ request('search') }}"
                data-translate="Enter the program you are interested in...">
              <button class="btn btn-dark" style="background-color:#474bc2;box-shadow:0px 4px 4px rgba(0,0,0,0.1);">
                <i class="bi bi-search"></i>
              </button>
            </div>
          </div>

          <div class="category-tabs text-center mb-4">
            @foreach ($categoryTabs as $cat)
            <a href="{{ route('intern.dashboard.before_approve', ['category' => $cat]) }}"
              class="btn {{ $currentCategory == $cat ? 'btn-category' : 'btn-outline-secondary' }} category-btn mx-1">
              {{ $cat }}
            </a>
            @endforeach
          </div>

          <div id="listings" class="listings">
            @forelse ($programs as $job)
            <div class="card mb-3">
              <div class="card-body row position-relative" style="background-color:white;margin:0;padding:0; border:0; border-radius: 8px; height:auto;">
                <!-- Left -->
                <div class="col-md-7 d-flex flex-column justify-content-start" style="background-color:#F3F5FC; margin:0;padding:20px; border-radius: 8px 0 0 8px;">
                  <h5 class="card-title" style="font-size:32px;">{{ $job->title }}</h5>
                  <p class="card-text" style="font-size:20px;">{{ $job->description }}</p>
                  <div class="row">
                    <div class="d-flex gap-2">
                      <button class="card-text" style="border:none; background-color:#D1D1F0; border-radius:4px; width:auto;height:30px;">
                        <small class="text-muted" style="font-size:16px;">{{ $job->category }}</small>
                      </button>
                      <button class="card-text" style="border:none; background-color:#B1BBE7; border-radius:4px;width:auto;height:30px;">
                        <small class="text-muted" style="font-size:16px;">{{ $job->total_positions }} positions</small>
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Right -->
                <div class="col-md-5 position-relative" style="padding:0; border-radius:0 8px 8px 0; overflow: hidden;">
                  <img class="card-image" src="{{ asset('assets/img/hrphoto.png') }}" alt="Job Image"
                    style="width: 100%; height: 100%; object-fit: cover; display: block; border-radius: 0 8px 8px 0;">
                  <a href="{{ route('intern.apply-auth', ['programId' => $job->id]) }}" class="btn btn-dark"
                    style="position: absolute; bottom: 10px; right: 10px; background-color:#474bc2;">
                    Apply
                  </a>
                </div>
              </div>
            </div>
            @empty
            <p class="text-center">No internship programs available.</p>
            @endforelse
          </div>

          <div class="mt-4 d-flex justify-content-center">
            {{ $programs->links('vendor.pagination.numbers-only') }}
          </div>



          <div id="pagination" class="pagination mt-4 d-flex justify-content-center">
            <!-- Pagination buttons will be dynamically created here -->
          </div>

        </div>
      </section>

    </div>

  </div>

</div>
@endsection

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const input = document.getElementById('searchInput');
    if (input) {
      input.focus();
      const length = input.value.length;
      input.setSelectionRange(length, length); // ✅ เคอร์เซอร์ไปอยู่ท้ายข้อความ
    }

    let timeout = null;

    input?.addEventListener('input', function() {
      clearTimeout(timeout);
      timeout = setTimeout(() => {
        const searchQuery = input.value.trim();
        const url = new URL(window.location.href);
        if (searchQuery) {
          url.searchParams.set('search', searchQuery);
        } else {
          url.searchParams.delete('search');
        }
        window.location.href = url.toString();
      }, 500);
    });
  });
</script>

<!-- <script>
  document.addEventListener('DOMContentLoaded', function() {
    const menuItems = document.querySelectorAll('.menu-item');
    const welcomeCard = document.querySelector('.card');
    const badge = document.querySelector('.badge');
    const boardCard = document.querySelector('.card.text-center');

    menuItems.forEach(item => {
      item.addEventListener('click', () => {
        // ✅ ลบ active จากทุกปุ่มเมนู
        menuItems.forEach(menu => {
          menu.classList.remove('active');
          const icon = menu.querySelector('i');
          if (icon) icon.style.color = 'black'; // Reset icon color
        });

        // ✅ ตั้ง active กับเมนูที่คลิก
        item.classList.add('active');
        const icon = item.querySelector('i');
        if (icon) icon.style.color = 'white'; // Set active icon

        // ✅ ซ่อนการ์ด welcome
        if (welcomeCard) welcomeCard.style.display = 'none';

        // ✅ เปลี่ยน badge เป็น Intern
        // if (badge) badge.textContent = 'Intern';

        // ✅ ปรับ style การ์ดกลาง
        if (boardCard) {
          boardCard.classList.add('my-board-centered', 'board-card-updated');
          boardCard.style.border = 'none';
          const heading = boardCard.querySelector('h4');
          if (heading) heading.style.display = 'none';
        }
      });
    });
  });
</script> -->