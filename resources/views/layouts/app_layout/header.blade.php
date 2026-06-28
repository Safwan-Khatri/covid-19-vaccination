   <style>    
        .site-navbar .site-navigation .site-menu .has-children .dropdown > li {
            min-width: fit-content !important;
        }
        
        .site-navbar .site-navigation .site-menu .has-children .dropdown {
            left: -10px !important;
        }
        
        /* Enhanced Dropdown Styling */
        .site-navbar .site-navigation .site-menu .has-children .dropdown {
            border-radius: 12px !important;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15) !important;
            border: 1px solid rgba(111, 66, 193, 0.1) !important;
            backdrop-filter: blur(10px) !important;
            background: rgba(255, 255, 255, 0.95) !important;
            padding: 8px 0 !important;
            margin-top: 8px !important;
            min-width: 200px !important;
        }
        
        .site-navbar .site-navigation .site-menu .has-children .dropdown > li > a {
            padding: 12px 20px !important;
            font-weight: 500 !important;
            color: #333 !important;
            transition: all 0.2s ease !important;
            border-radius: 6px !important;
            margin: 2px 8px !important;
            display: flex !important;
            align-items: center !important;
        }
        
        .site-navbar .site-navigation .site-menu .has-children .dropdown > li > a:hover {
            background: linear-gradient(135deg, rgba(111, 66, 193, 0.1), rgba(111, 66, 193, 0.05)) !important;
            color: #6f42c1 !important;
            transform: translateX(5px) !important;
        }
        
        .site-navbar .site-navigation .site-menu .has-children .dropdown .dropdown-divider {
            margin: 8px 0 !important;
            border-color: rgba(111, 66, 193, 0.1) !important;
        }
        
        /* Enhanced User Profile Dropdown */
        .site-navbar .site-navigation .site-menu .has-children > a {
            border-radius: 20px !important;
            padding: 8px 16px !important;
            transition: all 0.3s ease !important;
        }
        
        .site-navbar .site-navigation .site-menu .has-children > a:hover {
            background: rgba(111, 66, 193, 0.1) !important;
            color: #6f42c1 !important;
        }
        
        /* Register Dropdown Enhancement */
        .site-navbar .site-navigation .site-menu .has-children .dropdown .btn {
            margin: 0 !important;
            border-radius: 20px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
        }
        
        .site-navbar .site-navigation .site-menu .has-children .dropdown .btn:hover {
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
        }
        
        /* Icon spacing in dropdown items */
        .site-navbar .site-navigation .site-menu .has-children .dropdown > li > a i {
            margin-right: 8px !important;
            width: 16px !important;
            text-align: center !important;
        }
        
        /* Smooth dropdown animation */
        .site-navbar .site-navigation .site-menu .has-children:hover .dropdown {
            animation: dropdownFadeIn 0.3s ease-out !important;
        }
        
        @keyframes dropdownFadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Enhanced focus states */
        .site-navbar .site-navigation .site-menu .has-children .dropdown > li > a:focus {
            outline: 2px solid #6f42c1 !important;
            outline-offset: 2px !important;
        }
   </style>
   <header class="site-navbar light js-sticky-header site-navbar-target" role="banner" aria-label="Main Navigation">

       <div class="container-fluid">
           <div class="row align-items-center">

               <div class="col-6 col-xl-2">
                   <div class="mb-0 site-logo">
                        <a class="navbar-brand fw-bold" href="{{ route('covid_home') }}" style="font-size: 1.4rem; color: #6f42c1 !important; letter-spacing: 0.5px;">
                            <i class="fas fa-shield-virus me-2" aria-hidden="true"></i>
                            COVID-19
                        </a>
                   </div>
               </div>

               <div class="col-12 col-md-10 d-none d-xl-block">
                   <nav class="site-navigation position-relative text-right" role="navigation">

                       <ul class="site-menu main-menu js-clone-nav mr-auto d-none d-lg-block">
                           <li class="{{ request()->routeIs('home') || request()->routeIs('covid_home') ? 'active' : '' }}">
                               <a href="{{ route('home') }}" class="nav-link" aria-current="{{ request()->routeIs('home') || request()->routeIs('covid_home') ? 'page' : 'false' }}">Home</a>
                           </li>
                           @auth
                           <li class="{{ request()->routeIs('admin.dashboard') || request()->routeIs('hospital.dashboard') || request()->routeIs('patient.dashboard') ? 'active' : '' }}">
                               @if(auth()->user()->isAdmin())
                                   <a href="{{ route('admin.dashboard') }}" class="nav-link" aria-current="{{ request()->routeIs('admin.dashboard') ? 'page' : 'false' }}">Dashboard</a>
                               @elseif(auth()->user()->isHospital())
                                   <a href="{{ route('hospital.dashboard') }}" class="nav-link" aria-current="{{ request()->routeIs('hospital.dashboard') ? 'page' : 'false' }}">Dashboard</a>
                               @elseif(auth()->user()->isPatient())
                                   <a href="{{ route('patient.dashboard') }}" class="nav-link" aria-current="{{ request()->routeIs('patient.dashboard') ? 'page' : 'false' }}">Dashboard</a>
                               @endif
                           </li>
                           @endauth
                           <li class="{{ request()->routeIs('symptoms') ? 'active' : '' }}">
                               <a href="{{ route('symptoms') }}" class="nav-link" aria-current="{{ request()->routeIs('symptoms') ? 'page' : 'false' }}">Symptoms</a>
                           </li>
                           <li class="{{ request()->routeIs('about') ? 'active' : '' }}">
                               <a href="{{ route('about') }}" class="nav-link" aria-current="{{ request()->routeIs('about') ? 'page' : 'false' }}">About</a>
                           </li>
                           <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                               <a href="{{ route('contact') }}" class="nav-link" aria-current="{{ request()->routeIs('contact') ? 'page' : 'false' }}">Contact</a>
                           </li>
                            @guest
                             <li class="has-children">
                                    <a href="#" class="btn btn-primary rounded-pill px-4 py-1" style="color: white !important">
                                        Register
                                    </a>
                                    <ul class="dropdown">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('register') }}">
                                                <i class="fas fa-user-plus mr-3" aria-hidden="true"></i>Register as a Patient
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                           <a class="dropdown-item" href="{{ route('hospital.register') }}" >
                                                <i class="fas fa-hospital mr-3" aria-hidden="true"></i>Register as a Hospital
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a class="nav-link btn btn-danger rounded-pill px-4 py-1" href="{{ route('login') }}" style="color: white !important">
                                        <i class="fas fa-sign-in-alt mr-3" aria-hidden="true"></i>Login
                                    </a>
                                </li>
                                
                               
                            @endguest
                            @auth
                                <li class="has-children">
                                    <a href="#" class="nav-link">
                                        <i class="fas fa-user-circle mr-2" aria-hidden="true"></i>{{ Auth::user()->name }}
                                    </a>
                                    <ul class="dropdown">
                                        @if(auth()->user()->isPatient())
                                        <li>
                                            <a class="dropdown-item" href="{{ route('patient.profile') }}">
                                                <i class="fas fa-user me-2" aria-hidden="true"></i> Profile
                                            </a>
                                        </li>
                                        @endif
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-sign-out-alt me-2" aria-hidden="true"></i> Logout
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            @endauth
                        </ul>
                   </nav>
               </div>


               <div class="col-6 d-inline-block d-xl-none ml-md-0 py-3" style="position: relative; top: 3px;"><a href="#" class="site-menu-toggle js-menu-toggle float-right" aria-label="Toggle menu"><span class="icon-menu h3 text-black"></span></a>
               </div>

           </div>
       </div>

   </header>
