<style>
    .user-info-display {
        text-align: right;
        margin-right: 12px;
    }
    .user-info-display .user-name {
        font-weight: 600;
        font-size: 1rem;
        text-decoration: underline;
        margin-bottom: 2px;
        line-height: 1.2;
        color: #333;
    }
    .user-info-display .user-position {
        font-size: 0.9rem;
        margin-bottom: 2px;
        line-height: 1.2;
        color: #555;
    }
    .user-info-display .user-time {
        font-size: 0.75rem;
        color: #666;
        line-height: 1.2;
    }
</style>

<div class="header">
    <!-- navbar -->
    <div class="navbar-custom navbar navbar-expand-lg">
        <div class="container-fluid px-0 d-flex justify-content-between align-items-center">

            <!-- ✅ NAV TOGGLE (center/right side) -->
            <a id="nav-toggle" href="#!" class="ms-auto ms-md-0 me-0 me-lg-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-text-indent-left text-muted" viewBox="0 0 16 16">
                    <path
                    d="M2 3.5a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5zm.646 2.146a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1 0 .708l-2 2a.5.5 0 0 1-.708-.708L4.293 8 2.646 6.354a.5.5 0 0 1 0-.708zM7 6.5a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5zm-5 3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z"
                    />
                </svg>
            </a>

            <!-- ✅ LEFT SIDE LOGO / PICTURES -->
            <a class="navbar-brand d-flex align-items-center" href="{{ route('welcome') }}">
                <img src="{{ asset('images/jata.png') }}" alt="Jata" width="60" height="45" class="me-2" />
                <img src="{{ asset('images/dof_logo.jpg') }}" alt="DOF Logo" width="100" height="45" />
            </a>

            <!-- ✅ RIGHT SIDE NAV ITEMS -->
            <ul class="navbar-nav navbar-right-wrap ms-lg-auto d-flex nav-top-wrap align-items-center">
                <!-- user info display -->
                <li class="d-flex align-items-center">
                    <div class="user-info-display">
                        <div class="user-name">{{ strtoupper(auth()->user()->name) }}</div>
                        @php
                            $role = null;
                            if (auth()->user()->roles()->exists()) {
                                $role = auth()->user()->roles()->first()->name;
                            } else if (auth()->user()->hasSpecialPermission()) {
                                $role = 'SUPER ADMINISTRATOR';
                            }
                        @endphp
                        @if ($role)
                        <div class="user-position">{{ strtoupper($role) }}</div>
                        @endif
                        <div class="user-time" id="current-time">{{ now()->format('l, F d, Y g:i:s A') }}</div>
                    </div>
                </li>
                <!-- user avatar dropdown, etc. -->
                <li class="dropdown ms-2">
                    <a class="rounded-circle" href="#!" role="button" id="dropdownUser" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="avatar avatar-md avatar-indicators avatar-online">
                            <img alt="avatar" src="{{ empty(auth()->user()->profile_picture) ? asset('/images/avatar.png') : asset('/storage/profile-picture/'.auth()->user()->profile_picture) }}" class="rounded-circle" />
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                        <ul class="list-unstyled">
                            <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="me-2 icon-xxs dropdown-item-icon" data-feather="user"></i> Kemaskini Profil</a></li>
                            <li>
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="me-2 icon-xxs dropdown-item-icon" data-feather="power"></i> Log Keluar
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <!-- Hidden Logout Form -->
            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                @csrf
            </form>

        </div>
    </div>
</div>

<script>
    function updateTime() {
        const now = new Date();

        // Malay day names
        const days = ['Ahad', 'Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat', 'Sabtu'];

        // Malay month names
        const months = [
            'Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun',
            'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'
        ];

        const dayName = days[now.getDay()];
        const day = now.getDate();
        const monthName = months[now.getMonth()];
        const year = now.getFullYear();

        // Format time with Malay AM/PM
        let hours = now.getHours();
        const minutes = now.getMinutes().toString().padStart(2, '0');
        const seconds = now.getSeconds().toString().padStart(2, '0');

        // Determine Malay time period
        let ampm;
        if (hours === 0) { // 12 AM - 12:59 AM
            ampm = 'Tengah Malam';
        } else if (hours < 12) { // 1 AM - 11:59 AM
            ampm = 'Pagi';
        } else if (hours === 12) { // 12 PM - 12:59 PM
            ampm = 'Tengah Hari';
        } else if (hours < 19) { // 1 PM - 6:59 PM
            ampm = 'Petang';
        } else { // 7 PM - 11:59 PM
            ampm = 'Malam';
        }

        hours = hours % 12;
        hours = hours ? hours : 12; // 0 should be 12
        const timeString = `${hours}:${minutes}:${seconds} ${ampm}`;

        // Format the complete date and time in Malay
        const malayDateTime = `${dayName}, ${monthName} ${day}, ${year} ${timeString}`;

        document.getElementById('current-time').textContent = malayDateTime;
    }

    // Update time immediately and then every second
    updateTime();
    setInterval(updateTime, 1000);
</script>
