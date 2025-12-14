@extends('layouts.app_new_ui')

@php
    use Illuminate\Support\Str;

    $user = auth()->user();
    $roleNames = collect();
    $peranan = '';
    $isPemohon = false;

    if ($user) {
        $user->loadMissing('roles');
        $roleNames = $user->roles->pluck('name');
        $peranan = Str::lower($user->peranan ?? '');

        $isPemohon = $roleNames->contains(function ($role) {
            return Str::contains(Str::upper($role), 'PEMOHON');
        });
    }

    $appealKvp07Link = route('appeals.create', ['type' => 'kvp07']);
    $appealKvp08Link = route('appeals.create', ['type' => 'kvp08']);
    $appealUnifiedLink = route('appeals.amendment');

    if (! $isPemohon && $user) {
        if (Str::contains($peranan, 'pegawai perikanan')) {
            $appealKvp07Link = route('appeals.kvp07', ['review' => 'ppl']);
            $appealKvp08Link = route('appeals.kvp08', ['review' => 'ppl']);
            $appealUnifiedLink = route('appeals.amendment');
        } elseif (Str::contains($peranan, 'ketua cawangan')) {
            $appealKvp07Link = route('appeals.kvp07', ['review' => 'kcl']);
            $appealKvp08Link = route('appeals.kvp08', ['review' => 'kcl']);
            $appealUnifiedLink = route('appeals.amendment');
        } elseif (Str::contains($peranan, 'pengarah kanan')) {
            $appealKvp07Link = route('appeals.kvp07', ['review' => 'pk']);
            $appealKvp08Link = route('appeals.kvp08', ['review' => 'pk']);
            $appealUnifiedLink = route('appeals.amendment');
        } else {
            $appealKvp07Link = route('appeals.kvp07');
            $appealKvp08Link = route('appeals.kvp08');
            $appealUnifiedLink = route('appeals.amendment');
        }
    } else {
        $appealUnifiedLink = route('appeals.amendment');
    }
@endphp

@push('styles')
    <style type="text/css">
        #app-content {
            background-color: #3c2387 !important;
        }
        .corporate-navbar {
            margin-bottom: 0 !important;
        }

        /* Equal height cards */
        .row {
            display: flex;
            flex-wrap: wrap;
        }

        .row > [class*='col-'] {
            display: flex;
            flex-direction: column;
        }

        .card {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .card-body ul {
            flex: 1;
        }
        .child-menu a {
            font-size: 0.95rem;
        }

    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                    <div class="col-md mb-5">
<<<<<<< HEAD
                        <div class="card shadow-sm border-0 rounded-3">
                            <div class="card-body p-4">
                                @if ($isPemohon)
                <div class="row">
                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>KELULUSAN PEROLEHAN VESEL</b></label>
                                <ul>
                                    <li><a href="#">Permohonan Perolehan Vesel Dan Peralatan Menangkap Ikan C2</a></li>
                                    <li><a href="#">Permohonan Perolehan Vesel Dan Peralatan Menangkap Ikan C3/Vesel Angkut</a></li>
                                    <li><a href="#">Permohonan Perolehan Vesel MPPI</a></li>
                                    <li><a href="#">Permohonan Perolehan Vesel SKL</a></li>
                                    <li><a href="#">Permohonan Lesen Sampan</a></li>
                                    <li><a href="#">Permohonan Perolehan Vesel Dan Peralatan Menangkap Ikan Khas</a></li>
                                    <li><a href="{{ $appealUnifiedLink }}">Permohonan Rayuan Pinda Syarat / Lanjutan Tempoh Sah Kelulusan Perolehan</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>PENDAFTARAN PELESENAN VESEL</b></label>
                                <ul>
                                    <li><a href="#">Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan Zon A/B</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan Zon C</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan Zon C2</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan Zon C3/Vesel Angkut</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Vesel MPP</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Vesel SKL</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Sampan</a></li>
                                    <li><a href="#">Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan Khas</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>AKTIVITI PELESENAN</b></label>
                                <ul>
                                    <li><a href="#">Permohonan Pembaharuan Lesen Vesel</a></li>
                                    <li><a href="#">Permohonan Pembaharuan Lesen Sampan</a></li>
                                    <li><a href="#">Permohonan Pembaharuan Lesen Tamat Tempoh Lebih Daripada 1 Tahun</a></li>
                                    <li><a href="#">Permohonan Ganti Kulit</a></li>
                                    <li><a href="#">Permohonan Pembatalan Lesen Vesel</a></li>
                                    <li><a href="#">Permohonan Penggantian Lesen / Geran</a></li>
                                    <li><a href="#">Permohonan Tukar No. Pendaftaran Vesel</a></li>
                                    <li><a href="#">Permohonan Pembantu Taikong</a></li>
                                    <li><a href="#">Permohonan Tukar Tinplate</a></li>
                                    <li><a href="#">Laporan Vesel Tidak Beroperasi</a></li>
                                    <li><a href="#">Permohonan Lesen Pukat Tunda Musim Tengkujuh</a></li>
                                    <li><a href="#">Permohonan Pelupusan Vesel</a></li>
                                    <li><a href="#">Permohonan Geran Vesel</a></li>
                                    <li><a href="#">Permohonan Pindah Pangkalan Tetap</a></li>
                                    <li><a href="#">Permohonan Pindah Pangkalan Sementara</a></li>
                                    <li><a href="#">Permohonan Pangkalan Tambahan C3</a></li>
                                    <li><a href="#">Permohonan Lesen Peralatan Tambahan</a></li>
                                    <li><a href="#">Permohonan Ubahsuai Muatan Vesel</a></li>
                                    <li><a href="#">Permohonan Tukar Peralatan Utama</a></li>
                                    <li><a href="#">Permohonan Ganti Enjin Vesel</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>KRU</b></label>
                                <ul>
                                    <li><a href="{{ route('menu_PermohonanPendaftaranNelayan') }}">Permohonan Pendaftaran Nelayan</a></li>
                                    <li><a href="{{ route('menu_PembaharuanKadPendaftaranNelayan') }}">Permohonan Pembaharuan Kad Pendaftaran Nelayan</a></li>
                                    <li><a href="{{ route('menu_GantianKadPendaftaranNelayan') }}">Permohonan Gantian Kad Pendaftaran Nelayan</a></li>
                                    <li><a href="{{ route('menu_PembatalanPendaftaranNelayan') }}">Permohonan Pembatalan Pendaftaran Nelayan</a></li>
                                    <li><a href="{{ route('menu_KebenaranKruAsing') }}">Permohonan Kebenaran Penggunaan Kru Bukan Warganegara</a></li>
                                    <li><a href="{{ route('menu_KelulusanKruAsing') }}">Permohonan Kelulusan Penggunaan Kru Bukan Warganegara</a></li>
                                    <li><a href="{{ route('menu_PembaharuanKruAsing') }}">Permohonan Pembaharuan Penggunaan Kru Bukan Warganegara</a></li>
                                    <li><a href="{{ route('menu_PembatalanKruAsing') }}">Permohonan Pembatalan Penggunaan Kru Bukan Warganegara</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>SIJIL LALUAN PELAYARAN</b></label>
                                <ul>
                                    <li><a href="#">Permohonan Sijil Laluan Pelayaran Domestik</a></li>
                                    <li><a href="#">Permohonan Sijil Laluan Pelayaran Luar Negara</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>MAKLUMAT SOKONGAN</b></label>
                                <ul>
                                    <li><a href="#">Pengiraan Mata Kesalahan</a></li>
                                    <li><a href="#">Surat Tunjuk Sebab</a></li>
                                    <li><a href="#">Sijil PANTAS</a></li>
                                    <li><a href="#">Pengurusan Stok SSD</a></li>
                                    <li><a href="#">Status Stok Semasa</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                                @else
                                @auth
                                <div class="accordion" id="accordionMenu">
                                    @foreach (Module::getMenus() as $menu)
                                        @php
                                            $childMenus = $menu->getMenus($menu->id);
                                            $hasChildren = !$childMenus->isEmpty();
                                        @endphp

                                        <div class="accordion-item mb-2 border rounded-2">
                                            <h2 class="accordion-header" id="heading-{{ $menu->id }}">
                                                @if ($hasChildren)
                                                    <button class="accordion-button collapsed d-flex align-items-center"
                                                            type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#collapse-{{ $menu->id }}"
                                                            aria-expanded="false"
                                                            aria-controls="collapse-{{ $menu->id }}">
                                                        <i class="{{ $menu->icon ?? 'bi bi-folder' }} me-2"></i>
                                                        {{ Module::localize($menu->name) }}
                                                    </button>
                                                @else
                                                    <a href="{{ url(config('app.url_prefix').$menu->url) }}"
                                                    class="accordion-button collapsed text-decoration-none d-flex align-items-center bg-light">
                                                        <i class="{{ $menu->icon ?? 'bi bi-file' }} me-2"></i>
                                                        {{ Module::localize($menu->name) }}
                                                    </a>
                                                @endif
                                            </h2>

                                            @if ($hasChildren)
                                                <div id="collapse-{{ $menu->id }}" class="accordion-collapse collapse"
                                                    aria-labelledby="heading-{{ $menu->id }}"
                                                    data-bs-parent="#accordionMenu">
                                                    <div class="accordion-body">
                                                        <ul class="list-unstyled mb-0">
                                                            @foreach ($childMenus as $childMenu)
                                                                <li>
                                                                    <a href="{{ url(config('app.url_prefix').$childMenu->url) }}"
                                                                    class="d-block py-1 text-decoration-none {{ request()->is(ltrim(config('app.url_prefix').$childMenu->url, '/')) ? 'fw-bold text-primary' : 'text-dark' }}">
                                                                        <i class="bi bi-chevron-right small me-1"></i>
                                                                        {{ Module::localize($childMenu->name) }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                @endauth
                                @endif
                            </div>
                        </div>
                    </div>

                <div class="row mt-4">
                    <div class="col-12 d-flex flex-wrap gap-2 align-items-center">
                        <a href="{{ route('pelesenan2.index') }}" class="btn btn-primary btn-sm d-flex align-items-center">
                            <i class="fas fa-arrow-left me-2"></i> Kembali ke Pelesenan
                        </a>
                    </div>
                </div>

=======

                        <div class="row">
                            <div class="col-md-6 mb-5">
                                <div class="card">
                                    <div class="card-body">
                                        <label class="col-form-label" style="font-size:14px"><b>PROFIL</b></label>
                                        <ul>
                                            @auth
                                                
                                                @foreach (Module::getMenus() as $menu)
                                                    
                                                    @php
                                                        if($menu->tag == 'Profile') {
                                                            $childMenus = $menu->getMenus($menu->id);
                                                            foreach ($childMenus as $childMenu) {
                                                                echo '<li><a href="'.url(config('app.url_prefix').$childMenu->url).'">'.Module::localize($childMenu->name).'</a></li>';
                                                            }
                                                        }
                                                    @endphp
                                                    
                                                @endforeach
                                                
                                            @endauth
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-5">
                                <div class="card">
                                    <div class="card-body">
                                        <label class="col-form-label" style="font-size:14px"><b>KELULUSAN PEROLEHAN VESEL</b></label>
                                        
                                            @auth
                                            <ul>
                                                @foreach (Module::getMenus() as $menu)
                                                    @php
                                                        $childMenus = $menu->getMenus($menu->id);
                                                        $hasChildren = !$childMenus->isEmpty();
                                                    @endphp

                                                    @if($menu->tag == 'Perolehan') 

                                                        <li>

                                                            {{-- Parent Menu --}}
                                                            <a href="#" class="d-flex align-items-center text-decoration-none parent-toggle" data-target="child-{{ $menu->id }}">
                                                                {{ Module::localize($menu->name) }}
                                                            </a>

                                                            {{-- Child Menu --}}
                                                            @if ($hasChildren)
                                                                <ul id="child-{{ $menu->id }}"
                                                                    class="list-unstyled ms-4 mt-2 child-menu d-none">
                                                                    @foreach ($childMenus as $childMenu)
                                                                        <li class="mb-1">
                                                                            <a href="{{ url(config('app.url_prefix') . $childMenu->url) }}" class="text-decoration-none d-flex align-items-center
                                                                                    {{ request()->is(ltrim(config('app.url_prefix').$childMenu->url, '/')) 
                                                                                            ? 'fw-bold text-primary' 
                                                                                            : 'text-dark' }}">
                                                                                <i class="bi bi-chevron-right small me-1"></i>
                                                                                {{ Module::localize($childMenu->name) }}
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif

                                                        </li>

                                                    @endif
                                                @endforeach
                                            </ul>
                                            @endauth
                                        
                                    </div>
                                </div>
                            </div>
                        </div>

                        

                        <div class="row">
                            <div class="col-md-6 mb-5">
                                <div class="card">
                                    <div class="card-body">
                                        <label class="col-form-label" style="font-size:14px"><b>AKTIVITI PERLESENAN</b></label>
                                        @auth
                                            <ul>
                                                @foreach (Module::getMenus() as $menu)
                                                    @php
                                                        $childMenus = $menu->getMenus($menu->id);
                                                        $hasChildren = !$childMenus->isEmpty();
                                                    @endphp

                                                    @if($menu->tag == 'Pelesenan') 

                                                        <li>

                                                            {{-- Parent Menu --}}
                                                            <a href="#" class="d-flex align-items-center text-decoration-none parent-toggle" data-target="child-{{ $menu->id }}">
                                                                {{ Module::localize($menu->name) }}
                                                            </a>

                                                            {{-- Child Menu --}}
                                                            @if ($hasChildren)
                                                                <ul id="child-{{ $menu->id }}"
                                                                    class="list-unstyled ms-4 mt-2 child-menu d-none">
                                                                    @foreach ($childMenus as $childMenu)
                                                                        <li class="mb-1">
                                                                            <a href="{{ url(config('app.url_prefix') . $childMenu->url) }}" class="text-decoration-none d-flex align-items-center
                                                                                    {{ request()->is(ltrim(config('app.url_prefix').$childMenu->url, '/')) 
                                                                                            ? 'fw-bold text-primary' 
                                                                                            : 'text-dark' }}">
                                                                                <i class="bi bi-chevron-right small me-1"></i>
                                                                                {{ Module::localize($childMenu->name) }}
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif

                                                        </li>

                                                    @endif
                                                @endforeach
                                            </ul>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-5">
                                <div class="card">
                                    <div class="card-body">
                                        <label class="col-form-label" style="font-size:14px"><b>PENDAFTARAN PELESENAN VESEL</b></label>
                                        @auth
                                            <ul>
                                                @foreach (Module::getMenus() as $menu)
                                                    @php
                                                        $childMenus = $menu->getMenus($menu->id);
                                                        $hasChildren = !$childMenus->isEmpty();
                                                    @endphp

                                                    @if($menu->tag == 'Pendaftaran') 

                                                        <li>

                                                            {{-- Parent Menu --}}
                                                            <a href="#" class="d-flex align-items-center text-decoration-none parent-toggle" data-target="child-{{ $menu->id }}">
                                                                {{ Module::localize($menu->name) }}
                                                            </a>

                                                            {{-- Child Menu --}}
                                                            @if ($hasChildren)
                                                                <ul id="child-{{ $menu->id }}"
                                                                    class="list-unstyled ms-4 mt-2 child-menu d-none">
                                                                    @foreach ($childMenus as $childMenu)
                                                                        <li class="mb-1">
                                                                            <a href="{{ url(config('app.url_prefix') . $childMenu->url) }}" class="text-decoration-none d-flex align-items-center
                                                                                    {{ request()->is(ltrim(config('app.url_prefix').$childMenu->url, '/')) 
                                                                                            ? 'fw-bold text-primary' 
                                                                                            : 'text-dark' }}">
                                                                                <i class="bi bi-chevron-right small me-1"></i>
                                                                                {{ Module::localize($childMenu->name) }}
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif

                                                        </li>

                                                    @endif
                                                @endforeach
                                            </ul>
                                            @endauth
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-5">
                                <div class="card">
                                    <div class="card-body">
                                        <label class="col-form-label" style="font-size:14px"><b>KRU</b></label>
                                        @auth
                                            <ul>
                                                @foreach (Module::getMenus() as $menu)
                                                    @php
                                                        $childMenus = $menu->getMenus($menu->id);
                                                        $hasChildren = !$childMenus->isEmpty();
                                                    @endphp

                                                    @if($menu->tag == 'KRU') 

                                                        <li>

                                                            {{-- Parent Menu --}}
                                                            <a href="#" class="d-flex align-items-center text-decoration-none parent-toggle" data-target="child-{{ $menu->id }}">
                                                                {{ Module::localize($menu->name) }}
                                                            </a>

                                                            {{-- Child Menu --}}
                                                            @if ($hasChildren)
                                                                <ul id="child-{{ $menu->id }}"
                                                                    class="list-unstyled ms-4 mt-2 child-menu d-none">
                                                                    @foreach ($childMenus as $childMenu)
                                                                        <li class="mb-1">
                                                                            <a href="{{ url(config('app.url_prefix') . $childMenu->url) }}" class="text-decoration-none d-flex align-items-center
                                                                                    {{ request()->is(ltrim(config('app.url_prefix').$childMenu->url, '/')) 
                                                                                            ? 'fw-bold text-primary' 
                                                                                            : 'text-dark' }}">
                                                                                <i class="bi bi-chevron-right small me-1"></i>
                                                                                {{ Module::localize($childMenu->name) }}
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif

                                                        </li>

                                                    @endif
                                                @endforeach
                                            </ul>
                                            @endauth
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-5">
                                <div class="card">
                                    <div class="card-body">
                                        <label class="col-form-label" style="font-size:14px"><b>SIJIL LALUAN PELAYARAN</b></label>
                                        @auth
                                            <ul>

                                                @foreach (Module::getMenus() as $menu)
                                                    @php
                                                        $childMenus = $menu->getMenus($menu->id);
                                                        $hasChildren = !$childMenus->isEmpty();
                                                    @endphp

                                                    @if($menu->tag == 'SLP')
                                                        @php $found = true; @endphp

                                                        <li>

                                                            {{-- Parent Menu --}}
                                                            <a href="#" class="d-flex align-items-center text-decoration-none parent-toggle" data-target="child-{{ $menu->id }}">
                                                                {{ Module::localize($menu->name) }}
                                                            </a>

                                                            {{-- Child Menu --}}
                                                            @if ($hasChildren)
                                                                <ul id="child-{{ $menu->id }}"
                                                                    class="list-unstyled ms-4 mt-2 child-menu d-none">
                                                                    @foreach ($childMenus as $childMenu)
                                                                        <li class="mb-1">
                                                                            <a href="{{ url(config('app.url_prefix') . $childMenu->url) }}" class="text-decoration-none d-flex align-items-center
                                                                                    {{ request()->is(ltrim(config('app.url_prefix').$childMenu->url, '/')) 
                                                                                            ? 'fw-bold text-primary' 
                                                                                            : 'text-dark' }}">
                                                                                <i class="bi bi-chevron-right small me-1"></i>
                                                                                {{ Module::localize($childMenu->name) }}
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif

                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <label class="col-form-label" style="font-size:14px"><b>MAKLUMAT SOKONGAN</b></label>
                                        @auth
                                            <ul>

                                                @foreach (Module::getMenus() as $menu)
                                                    @php
                                                        $childMenus = $menu->getMenus($menu->id);
                                                        $hasChildren = !$childMenus->isEmpty();
                                                    @endphp

                                                    @if($menu->tag == 'Sokongan')
                                                        @php $found = true; @endphp

                                                        <li>

                                                            {{-- Parent Menu --}}
                                                            <a href="#" class="d-flex align-items-center text-decoration-none parent-toggle" data-target="child-{{ $menu->id }}">
                                                                {{ Module::localize($menu->name) }}
                                                            </a>

                                                            {{-- Child Menu --}}
                                                            @if ($hasChildren)
                                                                <ul id="child-{{ $menu->id }}"
                                                                    class="list-unstyled ms-4 mt-2 child-menu d-none">
                                                                    @foreach ($childMenus as $childMenu)
                                                                        <li class="mb-1">
                                                                            <a href="{{ url(config('app.url_prefix') . $childMenu->url) }}" class="text-decoration-none d-flex align-items-center
                                                                                    {{ request()->is(ltrim(config('app.url_prefix').$childMenu->url, '/')) 
                                                                                            ? 'fw-bold text-primary' 
                                                                                            : 'text-dark' }}">
                                                                                <i class="bi bi-chevron-right small me-1"></i>
                                                                                {{ Module::localize($childMenu->name) }}
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif

                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="d-flex align-items-center">
                            <a href="{{ route('pelesenan2.index') }}" class="btn btn-primary btn-sm d-flex align-items-center">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
>>>>>>> testerebi/pali_MS04&MS05_2
            </div>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".parent-toggle").forEach(function (el) {
            el.addEventListener("click", function (e) {
                e.preventDefault();
                let target = document.getElementById(this.dataset.target);
                target.classList.toggle("d-none");
            });
        });
    });
    </script>

@endsection
