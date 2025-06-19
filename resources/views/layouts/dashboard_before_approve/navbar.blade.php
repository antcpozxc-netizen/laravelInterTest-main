  <!-- Navbar -->
  @php
  $intern = Auth::guard('intern')->user();
  $hasSuccessApplication = \App\Models\Application::where('intern_id', $intern->id)
  ->whereNotNull('application_id')
  ->where('status', 'success')
  ->exists();

  @endphp

  @php
  use Illuminate\Support\Str;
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
    #realtime-box::-webkit-scrollbar {
      width: 6px;
    }

    #realtime-box::-webkit-scrollbar-thumb {
      background-color: #ccc;
      border-radius: 6px;
    }

    #realtime-box::-webkit-scrollbar-track {
      background: transparent;
    }

    /* /////////////////////////////////////////////////////// */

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
  </style>
  <nav class="navbar d-flex align-items-center justify-content-end">
    <div class="d-flex align-items-center">
      <div class="nav-items d-flex me-3">
        <a href="{{ url($hasSuccessApplication ? 'intern/home_page_onboard' : 'intern/home_page_dashboard_before_approve') }}"
          class="nav-item mx-3 " data-translate="Home">
          Home
        </a>
        <a href="{{ url('intern/home_page_dashboard_before_approve_program') }}"
          class="nav-item mx-3 ">
          Program
        </a>
        <a href="{{ url('intern/home_page_dashboard_before_approve_application_search') }}"
          class="nav-item mx-3 application-link">
          Application
        </a>
      </div>

      <!-- Language Dropdown -->
      <div class="dropdown" style="display: inline-block;">
        <button class="btn btn-white" style="border:none; background-color:white; color:#323438;" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
          <span id="dropdownLabel">EN</span> <i class="bi bi-chevron-down"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
          <li><a class="dropdown-item" href="#" onclick="updateLanguage('en')">EN</a></li>
          <li><a class="dropdown-item" href="#" onclick="updateLanguage('th')">THAI</a></li>
          <li><a class="dropdown-item" href="#" onclick="updateLanguage('my')">MYAN</a></li>
        </ul>
      </div>

      <div class="mx-3 position-relative">
        <i class="bi bi-bell" id="notification-bell" style="font-size: 1.5rem; cursor: pointer;"></i>

        <!-- Badge -->
        <span id="notification-count"
          class="position-absolute badge rounded-pill bg-danger"
          style="
          display: none;
          font-size: 0.75rem;
          padding: 4px 6px;
          top: -3px;           /* ↓ เลื่อนลงมา */
          right: -6px;        /* ← เลื่อนไปทางซ้าย */
          z-index: 10;
          color: white;
          pointer-events: none;
        ">
          0
        </span>
      </div>
      <div class="profile-icon mx-3">
        <img
          id="profileImage"
          src="{{ $avatarUrl }}"
          alt="Profile"
          class="profile-photo"
          style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; cursor: pointer;"
          onclick="window.location.href='{{ url('/intern/intern_profile') }}'" />
      </div>
    </div>
  </nav>
  <!-- กล่องแจ้งเตือน -->
  <div id="notification-box"
    class="card shadow"
    style="display: none; position: absolute; top: 50px; right: 100px; width: 350px; z-index: 999; background: white; border-radius: 8px; padding: 10px;">

    <div class="d-flex justify-content-between align-items-center px-2 mt-2">
      <!-- หัวข้อ -->
      <h6 class="fw-bold mb-0">Notifications</h6>

      <!-- ปุ่มลบทั้งหมดด้านขวา -->
      <a href="#" id="removeAllLink"
        class="text-danger d-flex align-items-center"
        style="font-size: 14px; margin-right: 10px; border-radius: 8px; transition: all 0.2s ease; text-decoration: none;">
        <i class="bi bi-trash me-1"></i> All
      </a>
    </div>
    <hr>

    <div id="realtime-box" style="max-height: 350px; overflow-y: auto;"></div>
  </div>




  <script>
    function updateLanguage(lang) {
      document.getElementById('dropdownLabel').innerText = lang.toUpperCase();

      const elements = document.querySelectorAll('[data-translate]');
      elements.forEach(el => {
        const key = el.getAttribute('data-translate');
        // ดึงข้อความจาก object หรือ API
        el.innerText = translations[lang][key] || key;
      });
    }
  </script>


  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const bell = document.querySelector('.bi-bell');
      const box = document.getElementById('notification-box');
      const realtimeBox = document.getElementById('realtime-box');

      bell.addEventListener('click', function() {
        box.style.display = box.style.display === 'none' ? 'block' : 'none';
      });

      // โหลดแจ้งเตือนเก่า
      fetch("/intern/notifications")
        .then(response => response.json())
        .then(data => {
          let unreadCount = data.filter(n => n.read_at === null).length;

          // อัปเดตตัวเลข
          const countBadge = document.getElementById('notification-count');
          countBadge.textContent = unreadCount;

          // ซ่อน badge ถ้าไม่มี unread
          countBadge.style.display = unreadCount > 0 ? 'inline-block' : 'none';

          // แสดงกล่องแจ้งเตือน
          data.forEach(notification => {
            realtimeBox.appendChild(buildNotificationBox(notification));
          });
        });


      // Real-time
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

        const internId = {{
            $intern -> id
          }};

        window.Echo.private('App.Models.Intern.' + internId)
          .notification((notification) => {
            const normalized = {
              id: notification.id,
              data: notification.data ?? notification,
              read_at: null,
              created_at: notification.created_at ?? new Date().toISOString(),
            };

            // แสดงกล่องใหม่
            realtimeBox.prepend(buildNotificationBox(normalized));

            // เพิ่มตัวเลขแจ้งเตือน
            const countBadge = document.getElementById('notification-count');
            let current = parseInt(countBadge.textContent);
            if (isNaN(current)) current = 0;
            const newCount = current + 1;
            countBadge.textContent = newCount;
            countBadge.style.display = 'inline-block';
          });

      }

      function timeAgo(dateString) {
        const now = new Date();
        const past = new Date(dateString);
        const seconds = Math.floor((now - past) / 1000);

        const intervals = [{
            label: 'year',
            seconds: 31536000
          },
          {
            label: 'month',
            seconds: 2592000
          },
          {
            label: 'day',
            seconds: 86400
          },
          {
            label: 'hour',
            seconds: 3600
          },
          {
            label: 'minute',
            seconds: 60
          },
          {
            label: 'second',
            seconds: 1
          },
        ];

        for (const interval of intervals) {
          const count = Math.floor(seconds / interval.seconds);
          if (count > 0) {
            return `${count} ${interval.label}${count !== 1 ? 's' : ''} ago`;
          }
        }

        return 'just now';
      }


      // สร้างกล่องแจ้งเตือน
      function buildNotificationBox(notification) {
        const data = notification.data;
        const id = notification.id;
        const isRead = notification.read_at !== null;

        const container = document.createElement('div');
        container.classList.add('position-relative', 'p-2', 'mb-2');
        container.style.backgroundColor = isRead ? '#fff' : '#f3f5fc';
        container.style.borderRadius = '8px';

        // Message + dot
        const messageRow = document.createElement('div');
        messageRow.classList.add('d-flex', 'align-items-start', 'gap-2');

        const dot = document.createElement('span');
        dot.style.width = '11px';
        dot.style.height = '6px';
        dot.style.borderRadius = '50%';
        dot.style.display = 'inline-block';
        dot.style.marginTop = '8px';

        // เปลี่ยนสีตามสถานะ
        dot.style.backgroundColor = isRead ? '#888' : '#8BC34A'; // สีเทาเข้ม (#888) ถ้าเคยอ่าน

        messageRow.appendChild(dot);

        const message = document.createElement('p');
        message.innerHTML = data.message;
        message.style.margin = 0;
        message.style.paddingRight = '10px';
        message.style.fontWeight = '500';
        messageRow.appendChild(message);
        container.appendChild(messageRow);

        // เวลา
        const time = document.createElement('p');
        time.textContent = timeAgo(notification.created_at); // 🔄 แทน .toLocaleString()
        time.style.fontSize = '14px';
        time.style.color = '#666';
        time.style.marginTop = '4px';
        time.style.marginLeft = '20px';
        container.appendChild(time);




        // ปุ่ม Read more
        if (!isRead) {
          const button = document.createElement('a');
          button.textContent = 'Read more';
          button.href = data.url;
          button.style.display = 'inline-block';
          button.style.padding = '6px 16px';
          button.style.border = '1px solid #333';
          button.style.borderRadius = '8px';
          button.style.textDecoration = 'none';
          button.style.color = '#000';
          button.style.fontWeight = '500';
          button.style.marginTop = '1px';
          button.style.marginLeft = '20px';
          button.style.transition = 'background-color 0.3s';
          button.style.backgroundColor = '#fff';

          button.addEventListener('mouseover', () => {
            button.style.backgroundColor = '#eee';
          });
          button.addEventListener('mouseout', () => {
            button.style.backgroundColor = '#fff';
          });

          // เมื่อกด -> mark as read
          button.addEventListener('click', () => {
            fetch(`/intern/notifications/${id}/mark-as-read`, {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
              }
            }).then(() => {
              // ลด count ลง
              const countBadge = document.getElementById('notification-count');
              let current = parseInt(countBadge.textContent);
              if (!isNaN(current) && current > 0) {
                const newCount = current - 1;
                countBadge.textContent = newCount;
                if (newCount === 0) countBadge.style.display = 'none';
              }
            });
          });


          container.appendChild(button);
        }

        // จุด 3 จุด
        const dropdown = document.createElement('div');
        dropdown.classList.add('dropdown', 'position-absolute');
        dropdown.style.top = '20px';
        dropdown.style.right = '1px';

        const toggle = document.createElement('button');
        toggle.setAttribute('type', 'button');
        toggle.setAttribute('data-bs-toggle', 'dropdown');
        // toggle.setAttribute('data-bs-offset', '0,20');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.style.border = 'none';
        toggle.style.background = 'none';
        toggle.style.cursor = 'pointer';
        toggle.innerHTML = '<i class="bi bi-three-dots-vertical"></i>';

        const menu = document.createElement('ul');
        menu.classList.add('dropdown-menu');
        // menu.style.position = 'absolute';
        // menu.style.top = '28px';

        const removeItem = document.createElement('li');
        const removeLink = document.createElement('a');
        removeLink.classList.add('dropdown-item', 'text-danger');
        removeLink.href = '#';
        removeLink.innerHTML = '<i class="bi bi-trash"></i> Remove';

        removeLink.addEventListener('click', function(e) {
          e.preventDefault();
          if (confirm('Are you sure you want to delete this notification?')) {
            fetch(`/intern/notifications/${id}`, {
              method: 'DELETE',
              headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
              }
            }).then(response => {
              if (response.ok) {
                container.remove();

                // เฉพาะอันที่ยังไม่อ่านเท่านั้นถึงจะลดเลข
                if (!isRead) {
                  const countBadge = document.getElementById('notification-count');
                  let current = parseInt(countBadge.textContent);
                  if (!isNaN(current) && current > 0) {
                    const newCount = current - 1;
                    countBadge.textContent = newCount;
                    if (newCount === 0) countBadge.style.display = 'none';
                  }
                }
              } else {
                alert('Failed to delete notification.');
              }
            });
          }
        });

        removeItem.appendChild(removeLink);
        menu.appendChild(removeItem);
        dropdown.appendChild(toggle);
        dropdown.appendChild(menu);
        container.appendChild(dropdown);



        return container;
      }



      // ซ่อนกล่องแจ้งเตือนเมื่อคลิกนอกกรอบ
      document.addEventListener('click', function(event) {
        const box = document.getElementById('notification-box');
        const bell = document.querySelector('.bi-bell');

        if (!box.contains(event.target) && !bell.contains(event.target)) {
          box.style.display = 'none';
        }
      });

      const removeAllLink = document.getElementById('removeAllLink');

      removeAllLink.addEventListener('mouseenter', () => {
        removeAllLink.style.backgroundColor = '#f8d7da'; // สีแดงอ่อน
        removeAllLink.style.color = '#842029'; // สีแดงเข้ม
      });

      removeAllLink.addEventListener('mouseleave', () => {
        removeAllLink.style.backgroundColor = 'transparent';
        removeAllLink.style.color = '#dc3545'; // Bootstrap danger สีแดง
      });

      document.getElementById('removeAllLink').addEventListener('click', function(e) {
        e.preventDefault();
        if (confirm('คุณแน่ใจหรือไม่ว่าต้องการลบการแจ้งเตือนทั้งหมด?')) {
          fetch('/intern/notifications', {
            method: 'DELETE',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
          }).then(response => {
            if (response.ok) {
              // ลบกล่องแจ้งเตือนทั้งหมด
              document.querySelectorAll('#realtime-box > div').forEach(el => el.remove());

              // รีเซ็ต badge
              const countBadge = document.getElementById('notification-count');
              countBadge.textContent = 0;
              countBadge.style.display = 'none';
            } else {
              alert('ไม่สามารถลบการแจ้งเตือนทั้งหมดได้');
            }
          });
        }
      });


    });
  </script>