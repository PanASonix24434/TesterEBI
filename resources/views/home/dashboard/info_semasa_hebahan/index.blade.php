@extends('layouts.app_new_ui')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">

                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <!-- Slide 1 -->
                        <div class="swiper-slide">
                            <img src="{{ asset('images/hebahan1.png') }}" class="img-fluid" alt="Slide 1">
                        </div>
                        <!-- Slide 2 -->
                        <div class="swiper-slide">
                            <img src="{{ asset('images/hebahan2.png') }}" class="img-fluid" alt="Slide 2">
                        </div>
                        <!-- Slide 3 -->
                        <div class="swiper-slide">
                            <img src="{{ asset('images/hebahan3.png') }}" class="img-fluid" alt="Slide 3">
                        </div>
                    </div>

                    <!-- Optional: Pagination and Navigation -->
                    {{-- <div class="swiper-pagination" style="margin-top:-300px;">
                    </div> --}}

                    <div class="swiper-pagination mt-2 text-center"></div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const utamaLink = document.querySelector('.corporate-nav-link[href*="dashboard2"]');
            const secondaryNavbar = document.getElementById('secondary-navbar');
            let isSecondaryVisible = false;

            if (utamaLink && secondaryNavbar) {
                utamaLink.addEventListener('click', function(e) {
                    e.preventDefault();

                    if (isSecondaryVisible) {
                        // Hide secondary navbar with smooth animation
                        secondaryNavbar.style.transition = 'all 0.3s ease-in-out';
                        secondaryNavbar.style.opacity = '0';
                        secondaryNavbar.style.transform = 'translateY(-10px)';

                        setTimeout(() => {
                            secondaryNavbar.style.display = 'none';
                        }, 300);

                        isSecondaryVisible = false;
                    } else {
                        // Show secondary navbar with smooth animation
                        secondaryNavbar.style.display = 'block';
                        secondaryNavbar.style.transition = 'all 0.3s ease-in-out';
                        secondaryNavbar.style.opacity = '0';
                        secondaryNavbar.style.transform = 'translateY(-10px)';

                        // Trigger reflow to ensure the element is rendered
                        secondaryNavbar.offsetHeight;

                        // Animate in
                        secondaryNavbar.style.opacity = '1';
                        secondaryNavbar.style.transform = 'translateY(0)';

                        isSecondaryVisible = true;
                    }
                });
            }
        });
    </script>
@endpush
