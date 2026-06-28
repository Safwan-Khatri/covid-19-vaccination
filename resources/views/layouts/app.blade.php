<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'COVID-19 Vaccination Booking System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --navbar-height: 64px;
            --navbar-link-radius: 6px;
            --brand-accent: #4CAF50;
        }

        body {
            padding-top: var(--navbar-height);
        }

        .navbar-brand {
            font-weight: bold;
            color: var(--brand-accent) !important;
        }

        /* Navbar UI/UX refinements */
        .navbar {
            min-height: var(--navbar-height);
            backdrop-filter: saturate(150%) blur(4px);
        }

        .navbar .nav-link {
            color: #f8f9fa !important;
            font-weight: 500;
            padding: 0.5rem 0.9rem;
            border-radius: var(--navbar-link-radius);
            transition: background-color 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus {
            background-color: rgba(76, 175, 80, 0.18) !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .navbar .nav-link.active {
            background-color: rgba(76, 175, 80, 0.28) !important;
            color: #ffffff !important;
        }

        .navbar-nav.me-auto {
            gap: .5rem;
        }

        /* Dropdown alignment fix on fixed header */
        .dropdown-menu {
            margin-top: .25rem;
            border-radius: .5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        /* Improve button legibility in header */
        .navbar .btn {
            border-width: 2px;
            transition: transform .15s ease, box-shadow .2s ease;
        }

        .navbar .btn:hover {
            transform: translateY(-1px);
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }

        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .btn-success {
            background-color: #198754;
            border-color: #198754;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .status-pending {
            color: #ffc107;
        }

        .status-approved {
            color: #198754;
        }

        .status-rejected {
            color: #dc3545;
        }

        .status-completed {
            color: #0d6efd;
        }

        @media (max-width: 991.98px) {
            :root {
                --navbar-height: 72px;
            }

            .navbar-nav .nav-item {
                margin-bottom: 0.5rem;
            }

            .navbar-nav .nav-link {
                padding: 0.75rem 1rem !important;
                text-align: center;
            }

            .navbar-nav.ms-auto .nav-item {
                margin-left: 0;
                margin-right: 0;
                width: 100%;
            }

            .navbar-nav.ms-auto .nav-link.btn {
                width: calc(100% - 2rem);
                margin: 0 1rem;
            }
        }

    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: linear-gradient(135deg, #1a365d 0%, #2d3748 100%); border-bottom: 2px solid rgba(76, 175, 80, 0.5); box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/covid_home" style="font-size: 1.4rem; color: #4CAF50 !important; letter-spacing: 0.5px;">
                <i class="fas fa-shield-virus me-2"></i>
                COVID-19 Vaccination
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0" style="gap: 0.8rem;">
                    <li class="nav-item">
                        <a class="nav-link text-light {{ request()->is('/covid_home') ? 'active' : '' }}" href="/covid_home" style="font-weight: 500; transition: all 0.3s ease; padding: 0.5rem 1rem; border-radius: 4px; {{ request()->is('/covid_home') ? 'background-color: rgba(76, 175, 80, 0.2) !important;' : '' }}">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light {{ request()->is('about') ? 'active' : '' }}" href="/about" style="font-weight: 500; transition: all 0.3s ease; padding: 0.5rem 1rem; border-radius: 4px; {{ request()->is('about') ? 'background-color: rgba(76, 175, 80, 0.2) !important;' : '' }}">
                            <i class="fas fa-info-circle me-1"></i>About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light {{ request()->is('services') ? 'active' : '' }}" href="/services" style="font-weight: 500; transition: all 0.3s ease; padding: 0.5rem 1rem; border-radius: 4px; {{ request()->is('services') ? 'background-color: rgba(76, 175, 80, 0.2) !important;' : '' }}">
                            <i class="fas fa-concierge-bell me-1"></i>Services
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light {{ request()->is('contact') ? 'active' : '' }}" href="/contact" style="font-weight: 500; transition: all 0.3s ease; padding: 0.5rem 1rem; border-radius: 4px; {{ request()->is('contact') ? 'background-color: rgba(76, 175, 80, 0.2) !important;' : '' }}">
                            <i class="fas fa-phone me-1"></i>Contact
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
                    @guest
                    <li class="nav-item me-2">
                        <a class="nav-link btn btn-outline-light rounded-pill px-4 py-2" href="{{ route('login') }}" style="font-size: 1rem; transition: all 0.3s ease; border-width: 2px;">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item me-2">
                        <a class="btn btn-success rounded-pill px-4 py-2" href="{{ route('register') }}" style="font-size: 1rem; background: #4CAF50; border: none; color: white; transition: all 0.3s ease; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <i class="fas fa-user-plus me-1"></i>Register
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-success rounded-pill px-4 py-2" href="{{ route('hospital.register') }}" style="font-size: 1rem; transition: all 0.3s ease; border-width: 2px;">
                            <i class="fas fa-hospital me-1"></i>Hospital Registration
                        </a>
                    </li>
                    @endguest
                    @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown" style="font-weight: 500;">
                            <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if(auth()->user()->isPatient())
                            <li><a class="dropdown-item" href="{{ route('patient.profile') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                            @endif
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-1"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-1"></i>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-dark text-light py-5 mt-5" style="background: linear-gradient(135deg, #1a365d 0%, #2d3748 100%) !important; border-top: 2px solid rgba(76, 175, 80, 0.5);">
        <div class="container">
            <div class="row">
                <!-- Quick Links -->
                <div class="col-md-3 mb-4">
                    <h5 class="fw-bold mb-4" style="color: #4CAF50; font-size: 1.1rem;">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="/covid_home" class="text-light text-decoration-none d-block py-1" style="transition: color 0.3s ease; border-radius: 4px;"><i class="fas fa-home me-2"></i>Home</a></li>
                        <li class="mb-2"><a href="/about" class="text-light text-decoration-none d-block py-1" style="transition: color 0.3s ease; border-radius: 4px;"><i class="fas fa-info-circle me-2"></i>About</a></li>
                        <li class="mb-2"><a href="/services" class="text-light text-decoration-none d-block py-1" style="transition: color 0.3s ease; border-radius: 4px;"><i class="fas fa-concierge-bell me-2"></i>Services</a></li>
                        <li class="mb-2"><a href="/contact" class="text-light text-decoration-none d-block py-1" style="transition: color 0.3s ease; border-radius: 4px;"><i class="fas fa-phone me-2"></i>Contact</a></li>
                    </ul>
                </div>

                <!-- Our Services -->
                <div class="col-md-3 mb-4">
                    <h5 class="fw-bold mb-4" style="color: #4CAF50; font-size: 1.1rem;">Our Services</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none d-block py-1" style="transition: color 0.3s ease; border-radius: 4px;"><i class="fas fa-syringe me-2"></i>Vaccination Booking</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none d-block py-1" style="transition: color 0.3s ease; border-radius: 4px;"><i class="fas fa-file-medical me-2"></i>Health Records</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none d-block py-1" style="transition: color 0.3s ease; border-radius: 4px;"><i class="fas fa-hospital me-2"></i>Hospital Management</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none d-block py-1" style="transition: color 0.3s ease; border-radius: 4px;"><i class="fas fa-virus me-2"></i>COVID Testing</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-md-3 mb-4">
                    <h5 class="fw-bold mb-4" style="color: #4CAF50; font-size: 1.1rem;">Contact Info</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-phone me-2" style="color: #4CAF50; width: 20px;"></i>
                            <span class="text-light">+92 300 1234567</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-envelope me-2" style="color: #4CAF50; width: 20px;"></i>
                            <span class="text-light">info@covidvaccination.pk</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-clock me-2" style="color: #4CAF50; width: 20px;"></i>
                            <span class="text-light">24/7 Support Available</span>
                        </li>
                    </ul>
                </div>

                <!-- Social Links -->
                <div class="col-md-3 mb-4">
                    <h5 class="fw-bold mb-4" style="color: #4CAF50; font-size: 1.1rem;">Follow Us</h5>
                    <div class="d-flex gap-3 mb-4">
                        <a href="#" class="text-light fs-5" style="transition: color 0.3s ease;"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-light fs-5" style="transition: color 0.3s ease;"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light fs-5" style="transition: color 0.3s ease;"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light fs-5" style="transition: color 0.3s ease;"><i class="fab fa-linkedin"></i></a>
                    </div>
                    <p class="text-light small" style="opacity: 0.8;">
                        Stay updated with the latest COVID-19 vaccination information and health tips.
                    </p>
                </div>
            </div>

            <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 2rem 0;">

            <div class="text-center">
                <p class="mb-2" style="color: rgba(255, 255, 255, 0.9); font-size: 0.95rem;">
                    &copy; 2024 COVID-19 Vaccination System. All rights reserved.
                </p>
                <div class="mt-2">
                    <a href="#" class="text-light text-decoration-none me-3" style="font-size: 0.85rem; opacity: 0.8; border-radius: 4px;">Privacy Policy</a>
                    <a href="#" class="text-light text-decoration-none me-3" style="font-size: 0.85rem; opacity: 0.8; border-radius: 4px;">Terms of Service</a>
                    <a href="#" class="text-light text-decoration-none" style="font-size: 0.85rem; opacity: 0.8; border-radius: 4px;">FAQ</a>
                </div>
            </div>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
