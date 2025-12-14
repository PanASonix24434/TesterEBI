<!DOCTYPE html>
<html lang="en" data-layout=horizontal>
	<head>
		<!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/js/bootstrap.min.js"></script>

        {{-- <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-M8S4MT3EYG"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());

            gtag('config', 'G-M8S4MT3EYG');
        </script> --}}

        <!-- Favicon icon-->
        <link rel="shortcut icon" type="image/x-icon" href="./assets/images/favicon/favicon.ico" />

        <!-- Color modes -->
        <script src="./assets/js/vendors/color-modes.js"></script>

        @include('layouts.style')
        <style type="text/css">
            .corporate-navbar {
                background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
                box-shadow: 0 4px 20px rgba(59, 130, 246, 0.15);
                border-bottom: 3px solid rgba(255, 255, 255, 0.1);
                position: relative;
                overflow: hidden;
                margin-bottom: 1rem;
            }

            .corporate-navbar::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                            radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
                            radial-gradient(circle at 40% 80%, rgba(255, 255, 255, 0.08) 0%, transparent 50%);
                pointer-events: none;
                animation: float 6s ease-in-out infinite;
            }

            @keyframes float {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                50% { transform: translateY(-10px) rotate(1deg); }
            }

            .corporate-navbar::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 2px;
                background: linear-gradient(90deg, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0.3) 100%);
            }

            .corporate-nav {
                gap: 0.5rem;
            }

            .corporate-nav-link {
                color: rgba(255, 255, 255, 0.9) !important;
                font-weight: 500;
                font-size: 0.95rem;
                padding: 0.75rem 1.25rem !important;
                border-radius: 8px;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                text-align: center;
            }

            .corporate-nav-link:hover {
                color: #ffffff !important;
                background: rgba(255, 255, 255, 0.2);
                box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .corporate-nav-link.active {
                color: #ffffff !important;
                background: rgba(255, 255, 255, 0.25);
                font-weight: 600;
                border: 1px solid rgba(255, 255, 255, 0.3);
                box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);
            }


            .corporate-toggler {
                border: 2px solid rgba(255, 255, 255, 0.4);
                border-radius: 8px;
                padding: 0.6rem;
                transition: all 0.3s ease;
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(10px);
            }

            .corporate-toggler:hover {
                border-color: rgba(255, 255, 255, 0.8);
                background: rgba(255, 255, 255, 0.15);
                transform: scale(1.05);
                box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);
            }

            .corporate-toggler .icon-bar {
                background-color: #ffffff;
                height: 2px;
                width: 20px;
                display: block;
                margin: 3px 0;
                transition: all 0.3s ease;
                border-radius: 1px;
            }

            .corporate-toggler:not(.collapsed) .top-bar {
                transform: rotate(45deg) translate(5px, 5px);
            }

            .corporate-toggler:not(.collapsed) .middle-bar {
                opacity: 0;
            }

            .corporate-toggler:not(.collapsed) .bottom-bar {
                transform: rotate(-45deg) translate(7px, -6px);
            }

            /* Responsive adjustments */
            @media (max-width: 991.98px) {
                .corporate-nav {
                    background: rgba(255, 255, 255, 0.1);
                    border-radius: 16px;
                    margin-top: 1rem;
                    padding: 1.5rem;
                    backdrop-filter: blur(15px);
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    box-shadow: 0 8px 32px rgba(59, 130, 246, 0.2);
                }

                .corporate-nav-link {
                    margin-bottom: 0.75rem;
                    border-radius: 10px;
                    justify-content: center;
                    text-align: center;
                }

                .corporate-nav-link:last-child {
                    margin-bottom: 0;
                }
            }

            /* Animation for smooth transitions */
            .navbar-collapse {
                transition: all 0.3s ease;
            }

            /* Subtle animation for the navbar */
            @keyframes slideInFromTop {
                from {
                    transform: translateY(-10px);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }

            .corporate-navbar {
                animation: slideInFromTop 0.6s ease-out;
            }

            /* Secondary Navbar Styling */
            .secondary-navbar {
                margin-top: 0;
                position: relative;
                z-index: 10;
                background: linear-gradient(135deg, #ff1a1a 0%, #e60000 100%);
                box-shadow: 0 8px 25px rgba(255, 26, 26, 0.2);
                border: none;
                overflow: hidden;
                padding: 0;
            }

            .secondary-navbar::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 3px;
                background: linear-gradient(90deg, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0.4) 100%);
            }

            .secondary-navbar::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: radial-gradient(circle at 30% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                            radial-gradient(circle at 70% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
                pointer-events: none;
                animation: float 8s ease-in-out infinite;
            }

            .secondary-nav {
                gap: 0.5rem;
            }

            .secondary-nav-link {
                color: rgba(255, 255, 255, 0.9) !important;
                font-weight: 500;
                font-size: 0.95rem;
                padding: 0.75rem 1.25rem !important;
                border-radius: 8px;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                text-align: center;
                border: 1px solid transparent;
            }

            .secondary-nav-link:hover {
                color: #ffffff !important;
                background: rgba(255, 255, 255, 0.2);
                box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }

            .secondary-nav-link.active {
                color: #ffffff !important;
                background: rgba(255, 255, 255, 0.25);
                font-weight: 600;
                border: 1px solid rgba(255, 255, 255, 0.4);
                box-shadow: 0 4px 15px rgba(255, 255, 255, 0.3);
                position: relative;
            }

            .secondary-nav-link.active::before {
                content: '';
                position: absolute;
                bottom: -1px;
                left: 50%;
                transform: translateX(-50%);
                width: 60%;
                height: 3px;
                background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.8) 50%, transparent 100%);
                border-radius: 2px;
            }

            /* Responsive adjustments for secondary nav */
            @media (max-width: 991.98px) {
                .secondary-nav {
                    flex-direction: column;
                    gap: 0.75rem;
                    padding: 1.5rem 0;
                }

                .secondary-nav-link {
                    width: 100%;
                    justify-content: center;
                    margin-bottom: 0.5rem;
                }

                .secondary-nav-link:last-child {
                    margin-bottom: 0;
                }
            }
        </style>
        @stack('styles')

		<title>Sistem e-Lesen 2.0</title>
	</head>

	<body>

        <main id="main-wrapper" class="main-wrapper">
			<!-- header -->
            @include('inc.header')

			<!-- navbar -->
            @include('inc.navbar')

            <!-- Content -->
            @yield('content')

		</main>

        @include('inc.script')
        @stack('scripts')
	</body>
</html>
