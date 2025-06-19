@php
$intern = Auth::guard('intern')->user();
$hasSuccessApplication = \App\Models\Application::where('intern_id', $intern->id)
->whereNotNull('application_id')
->where('status', 'success')
->exists();

@endphp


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


<style>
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
</style>




<!-- Sidebar -->
<div class="col-md-3 sidebar" style="position: relative; top: -30px; left: 30px; z-index: 1; margin-right: 20px;">
  <i class="bi bi-list" style="font-size:25px;"></i><a class="navbar-brand" style="font-size:30px;" href="#">INTERNPLUS</a>
  <hr />
  <a href="{{ url($hasSuccessApplication ? 'intern/home_page_onboard_assignment_task' : 'intern/home_page_dashboard_before_approve') }}"
    class="menu-item {{ request()->is('intern/home_page_onboard_assignment_task') ? 'active' : '' }}">
    <i class="fa-regular fa-clipboard"></i> Assignments Task
  </a>

  <a href="{{ url($hasSuccessApplication ? 'intern/home_page_onboard' : 'intern/home_page_dashboard_before_approve') }}"
    class="menu-item {{ request()->is('intern/home_page_onboard') ? 'active' : '' }}">
    <i class="fa-regular fa-calendar"></i> Timesheet
  </a>

  <a href="{{ url($hasSuccessApplication ? 'intern/home_page_onboard' : 'intern/home_page_dashboard_before_approve') }}"
    class="menu-item {{ request()->is('intern/home_page_onboard') ? 'active' : '' }}">
    <i class="fa-solid fa-phone-slash"></i> Leave
  </a>

  <a href="{{ url($hasSuccessApplication ? 'intern/home_page_onboard' : 'intern/home_page_dashboard_before_approve') }}"
    class="menu-item {{ request()->is('intern/home_page_onboard') ? 'active' : '' }}">
    <i class="fa-regular fa-file-lines"></i> Report
  </a>

  <a href="{{ url($hasSuccessApplication ? 'intern/home_page_onboard' : 'intern/home_page_dashboard_before_approve') }}"
    class="menu-item {{ request()->is('intern/home_page_onboard') ? 'active' : '' }}">
    <i class="fa-regular fa-user"></i> Supervisor
  </a>

  <a href="{{ url($hasSuccessApplication ? 'intern/home_page_onboard' : 'intern/home_page_dashboard_before_approve') }}"
    class="menu-item {{ request()->is('intern/home_page_onboard') ? 'active' : '' }}">
    <i class="bi bi-shield"></i> Rules & Policies
  </a>

  <a href="{{ url($hasSuccessApplication ? 'intern/home_page_onboard' : 'intern/home_page_dashboard_before_approve') }}"
    class="menu-item {{ request()->is('intern/home_page_onboard') ? 'active' : '' }}">
    <i class="bi bi-archive"></i> Offboard
  </a>

  <a href="{{ url($hasSuccessApplication ? 'intern/home_page_onboard' : 'intern/home_page_dashboard_before_approve') }}"
    class="menu-item {{ request()->is('intern/home_page_onboard') ? 'active' : '' }}">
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
        style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;"
        onclick="window.location.href='{{ url('/intern/intern_profile') }}'" />
    </label>
    <div class="d-flex flex-column flex-grow-1">
      <p class="mb-0 fw-bold" style="font-size: 16px;">{{ $fullName }}</p>
      <span class="badge text-black" style="width: fit-content; border-radius:4px; background-color:#B1BBE7;">
        @if ($hasSuccessApplication)
        Intern
        @else
        Candidate
        @endif
      </span>
    </div>
    <form method="POST" action="{{ route('intern.logout') }}" style="display: inline;">
      @csrf
      <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;">
        <i class="bi bi-box-arrow-right action-icon" title="Logout" style="font-size: 24px; color: #333;"></i>
      </button>
    </form>
  </div>

</div>


<!-- <script>
  document.addEventListener("DOMContentLoaded", () => {
    const menuItems = document.querySelectorAll('.menu-item');

    menuItems.forEach(item => {
      item.addEventListener('click', () => {
        // ลบ active จากทุกเมนู
        menuItems.forEach(i => i.classList.remove('active'));
        // เพิ่ม active ให้เมนูที่ถูกคลิก
        item.classList.add('active');
      });
    });
  });
</script> -->