@php
    $authUser = Auth::user();
    $isPemohon = false;

    if ($authUser) {
        $authUser->loadMissing('roles');
        $isPemohon = $authUser->roles->pluck('name')->contains(function ($roleName) {
            return \Illuminate\Support\Str::contains(strtoupper($roleName), 'PEMOHON');
        });
    }
@endphp

<div class="navbar-horizontal nav-dashboard corporate-navbar">
	<div class="container-fluid">
		<nav class="navbar navbar-expand-lg navbar-default navbar-dropdown p-0">
			<div class="d-flex d-lg-block justify-content-between align-items-center w-100 w-lg-0 py-3 px-4 px-md-2 px-lg-0">
				<span class="d-lg-none text-white fw-semibold">Menu</span>
				<!-- Button -->
				<button class="navbar-toggler ms-2 collapsed corporate-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-default" aria-controls="navbar-default" aria-expanded="false" aria-label="Toggle navigation">
					<span class="icon-bar top-bar mt-0"></span>
					<span class="icon-bar middle-bar"></span>
					<span class="icon-bar bottom-bar"></span>
				</button>
			</div>
			<!-- Collapse -->
			<div class="navbar-collapse px-6 px-lg-0 collapse" id="navbar-default">
				<ul class="navbar-nav corporate-nav">
                    @if (Auth::user()->hasAccess('dashboard'))
					<li class="nav-item">
						<a class="nav-link corporate-nav-link" href="{{ $isPemohon ? route('pelesenan') : route('dashboard2') }}">Utama</a>
					</li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link corporate-nav-link" href="{{ $isPemohon ? route('pelesenan') : route('pelesenan2.index') }}">Modul</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link corporate-nav-link" href="{{ route('manual_pengguna.index') }}">Manual Pengguna</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link corporate-nav-link" href="{{ route('pekeliling2.index') }}">Pekeliling</a>
                    </li>
				</ul>
			</div>
		</nav>
	</div>
</div>

@if (! $isPemohon)
<div class="navbar-horizontal nav-dashboard secondary-navbar" id="secondary-navbar" style="display: none;">
    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg navbar-default navbar-dropdown p-0">
            <div class="d-flex d-lg-block justify-content-between align-items-center w-100 w-lg-0 py-3 px-4 px-md-2 px-lg-0">
                <span class="d-lg-none text-white fw-semibold">Menu</span>
            </div>
            <!-- Collapse -->
            <div class="navbar-collapse px-6 px-lg-0 collapse show" id="navbar-secondary">
                <ul class="navbar-nav secondary-nav" id="pills-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link secondary-nav-link" href="{{ route('dashboard2') }}">Tindakan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link secondary-nav-link" href="{{ route('infografik') }}">Infografik</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link secondary-nav-link" href="{{ route('info_semasa_hebahan') }}">Info Semasa / Hebahan</a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>
@endif
