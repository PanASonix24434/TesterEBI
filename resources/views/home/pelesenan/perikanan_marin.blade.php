@extends('layouts.app_new_ui')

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
