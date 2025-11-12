@extends('layouts.app_new_ui')

@push('styles')
    <style type="text/css">
        #app-content {
            background-color: #D3D3D3 !important;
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
       .accordion-button {
    font-weight: 600;
    background-color: #f8f9fa;
    border-radius: 0.5rem;
    transition: all 0.2s ease;
}

.accordion-button:not(.collapsed) {
    background-color: #0d6efd;
    color: #fff;
    box-shadow: none;
}

.accordion-item {
    border: none;
}

.accordion-body a:hover {
    color: #0d6efd;
}

    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-4 col-4 mb-5">
                        <!-- card -->
                        <div class="card interactive-card" style="height: 170px;">
                            <!-- card body -->
                            <a href="{{ route('pelesenan2.perikanan_marin') }}" class="card-link">
                                <div class="card-body">
                                    <!-- heading -->
                                    <div class="text-center">
                                        <img src="{{ asset('images/profil_vesel.PNG') }}" alt="Perikanan Marin" class="card-icon" height="60px" width="60px">
                                    </div>
                                    <h4 class="card-title">PERIKANAN MARIN</h4>
                                </div>
                            </a>
                        </div>
                        <div class="d-flex align-items-center">
                            <a href="{{ url()->previous() }}" class="btn btn-primary btn-sm d-flex align-items-center">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                    </div>
                
                    <div class="col-md-8 mb-5">
                        <div class="card shadow-sm border-0 rounded-3">
                            <div class="card-body p-4">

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

                            </div>
                        </div>
                    </div>
                </div>


                <!-- Back Button -->
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <a href="{{ url()->previous() }}" class="btn btn-primary btn-sm d-flex align-items-center">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
