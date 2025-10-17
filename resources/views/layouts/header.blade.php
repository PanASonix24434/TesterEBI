<div class="header">
    <!-- navbar -->
    <div class="navbar-custom navbar navbar-expand-lg">
    <div class="container-fluid px-0">
        <!--<a class="navbar-brand d-block d-md-none" href="{{ route('dashboard') }}">
        <img src="{{ asset('assets/images/brand/logo/logo1.png') }}" height="70" width="120" alt="Logo" />
        </a>-->

        <a id="nav-toggle" href="#!" class="ms-auto ms-md-0 me-0 me-lg-3">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-text-indent-left text-muted" viewBox="0 0 16 16">
            <path
            d="M2 3.5a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5zm.646 2.146a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1 0 .708l-2 2a.5.5 0 0 1-.708-.708L4.293 8 2.646 6.354a.5.5 0 0 1 0-.708zM7 6.5a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5zm0 3a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5zm-5 3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z"
            />
        </svg>
        </a>

        <!--Navbar nav -->
        <ul class="navbar-nav navbar-right-wrap ms-lg-auto d-flex nav-top-wrap align-items-center ms-4 ms-lg-0">
        <li>
            <div class="dropdown">
            <button class="btn btn-ghost btn-icon rounded-circle" type="button" aria-expanded="false" data-bs-toggle="dropdown" aria-label="Toggle theme (auto)">
                <i class="bi theme-icon-active"></i>
                <span class="visually-hidden bs-theme-text">Toggle theme</span>
            </button>
            
            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bs-theme-text">
                <!-- Date and Time -->
                <li class="nav-item datetime-item" style="margin-bottom: -5px ; margin-top: 3px;">
                    <div id="datetime" class="datetime"></div>
                </li>
                <!--<li>
                <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light" aria-pressed="false">
                    <i class="bi theme-icon bi-sun-fill"></i>
                    <span class="ms-2">Light</span>
                </button>
                </li>
                <li>
                <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark" aria-pressed="false">
                    <i class="bi theme-icon bi-moon-stars-fill"></i>
                    <span class="ms-2">Dark</span>
                </button>
                </li>
                <li>
                <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto" aria-pressed="true">
                    <i class="bi theme-icon bi-circle-half"></i>
                    <span class="ms-2">Auto</span>
                </button>
                </li>-->
            </ul>
            </div>
        </li>

        <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
            @csrf
        </form>

        <!-- List -->
        <li class="dropdown ms-2">
            <a class="rounded-circle" href="#!" role="button" id="dropdownUser" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <div class="avatar avatar-md avatar-indicators avatar-online">
                <img alt="avatar" src="{{ empty(Auth::user()->profile_picture) ? asset('/images/avatar.png') : asset('/storage/profile-picture/'.Auth::user()->profile_picture) }}" class="rounded-circle" />
            </div>
            </a>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
            <div class="px-4 pb-0 pt-2">
                <div class="lh-1">
                <h5 class="mb-1">{{ Auth::user()->name }}</h5>
                <h5 class="mb-1">
                    <span style="font-weight: normal;">
                        @if(Auth::user()->roles->isNotEmpty())
                            {{ Auth::user()->roles->map(fn($role) => $role->name)->join(', ') }}
                        @endif
                    </span>
                </h5>

                </div>
                <div class="dropdown-divider mt-3 mb-2"></div>
            </div>

            <ul class="list-unstyled">
                <li>
                @php
                    $profile = \App\Models\ProfileUser::where('user_id', auth()->id())->first();
                @endphp

                @if ($profile)
                    @php
                        $link = null;

                        switch ($profile->user_type) {
                            case 1: // PEMOHON LESEN VESEL (NELAYAN LAUT)
                            case 2: // PEMOHON LESEN VESEL (NELAYAN DARAT)
                            case 3: // PENGUSAHA SKL
                                $link = route('profile.handleProfile');
                                break;

                            case 4: // PENTADBIR HARTA
                            case 6: // PEWARIS
                                $link = route('profile.inheritance.admin.edit', $profile->id);
                                break;

                            case 5: // PENGURUS VESEL
                                // Cari permohonan berkaitan
                                $application = $profile->applications()->latest()->first();
                                if ($application) {
                                    $link = route('profile.vesselmanager.edit', $application->id);
                                }
                                break;
                        }
                    @endphp

                    @if ($link)
                        <a class="dropdown-item d-flex align-items-center" href="{{ $link }}">
                            <i class="me-2 icon-xxs dropdown-item-icon" data-feather="user"></i>
                            Kemaskini Profil
                        </a>
                    @endif
                @endif

                </li>
                <li>
                <a class="dropdown-item" href="{{ route('profile.password.change', auth()->id()) }}">
                    <i class="me-2 icon-xxs dropdown-item-icon" data-feather="lock"></i>
                    Tukar Kata Laluan
                </a>
                </li>
                <li>
                <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="me-2 icon-xxs dropdown-item-icon" data-feather="power"></i>
                    Log Keluar
                </a>
                </li>
            </ul>
            </div>
        </li>
        </ul>
    </div>
    </div>
</div>