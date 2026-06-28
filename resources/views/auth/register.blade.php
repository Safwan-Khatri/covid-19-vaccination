<!doctype html>
<html lang="en">

<head>
  <title>Register - COVID-19 Vaccination System</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Fonts & Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;700;900&display=swap" rel="stylesheet">

  <!-- Bootstrap & Custom -->
  <link rel="stylesheet" href="{{ asset('fonts/icomoon/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/jquery-ui.css') }}">
  <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/owl.theme.default.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/jquery.fancybox.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.css') }}">
  <link rel="stylesheet" href="{{ asset('fonts/flaticon/font/flaticon.css') }}">
  <link rel="stylesheet" href="{{ asset('fonts/flaticon-covid/font/flaticon.css') }}">
  <link rel="stylesheet" href="{{ asset('css/aos.css') }}">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

  <style>
    .login-wrapper {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      overflow: hidden;
      /* max-width: 1100px; */
      width: 85%;
      margin: 100px auto 50px auto;
    }

    .login-left {
      background: linear-gradient(145deg, #6f42c1, #875ed1);
      color: white;
      padding: 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      text-align: center;
    }

    .login-left i {
      font-size: 60px;
      margin-bottom: 20px;
      opacity: 0.9;
    }

    .login-left h2 {
      font-weight: 900;
      margin-bottom: 10px;
    }

    .login-left h4 {
      font-weight: 600;
      margin-bottom: 30px;
    }

    .login-left .feature {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
      text-align: left;
    }

    .login-left .feature i {
      font-size: 22px;
      background: rgba(255, 255, 255, 0.2);
      padding: 12px;
      border-radius: 50%;
      margin-right: 15px;
    }

    .login-right {
      padding: 50px;
    }

    .login-right h3 {
      font-weight: 800;
      margin-bottom: 10px;
    }

    .form-control {
      border-radius: 12px;
      height: 55px;
    }

    .btn-custom {
      border-radius: 12px;
      padding: 14px;
      font-weight: 600;
    }

    .small-text {
      font-size: 14px;
    }
  </style>
</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

  <div class="site-wrap">

    <!-- Header -->
    @include('layouts.app_layout.header')
    <!-- END Header -->

    <!-- REGISTRATION SECTION -->
    <div class="login-wrapper row g-0">
        <!-- Left Section -->
        <div class="col-lg-6 login-left d-none d-lg-flex flex-column">
            <i class="fas fa-syringe"></i>
            <h2>COVID-19</h2>
            <h4>Vaccination System</h4>
            <div class="feature"><i class="fas fa-user-shield"></i> Secure Patient Records</div>
            <div class="feature"><i class="fas fa-hospital-user"></i> Hospital Management</div>
            <div class="feature"><i class="fas fa-notes-medical"></i> Vaccination Tracking</div>
        </div>
        
         <!-- Right Section -->
         <div class="col-lg-6 login-right">
             <div class="text-center mb-4">
                 <h3>Registration</h3>
             </div>

            @if(session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

             <form method="POST" action="{{ route('register') }}">
                 @csrf

                 <div class="row g-3">
                     <div class="col-md-6 mb-3">
                         <div class="form-floating">
                             <label for="name"><i class="fas fa-user text-primary opacity-75 mr-2"></i>Full Name</label>
                             <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                    id="name" name="name" value="{{ old('name') }}" placeholder="Full Name" required minlength="2" maxlength="255" pattern="^[A-Za-zÀ-ž .'-]{2,255}$" title="Only letters, spaces, dots, apostrophes and hyphens are allowed">
                             @error('name') <div class="invalid-feedback fw-medium">{{ $message }}</div> @enderror
                         </div>
                     </div>

                     <div class="col-md-6 mb-3">
                         <div class="form-floating">
                             <label for="email"><i class="fas fa-envelope text-primary opacity-75 mr-2"></i>Email Address</label>
                             <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                    id="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required maxlength="255" inputmode="email" pattern="^[^\s@]+@[^\s@]+\.[^\s@]+$" title="Enter a valid email address">
                             @error('email') <div class="invalid-feedback fw-medium">{{ $message }}</div> @enderror
                         </div>
                     </div>
                 </div>

                 <div class="row g-3">
                     <div class="col-md-6 mb-3">
                         <div class="form-floating">
                             <label for="phone"><i class="fas fa-phone text-primary opacity-75 mr-2"></i>Phone Number</label>
                             <input type="tel" class="form-control form-control-lg @error('phone') is-invalid @enderror" 
                                    id="phone" name="phone" value="{{ old('phone') }}" placeholder="Phone Number" required>
                             @error('phone') <div class="invalid-feedback fw-medium">{{ $message }}</div> @enderror
                         </div>
                     </div>

                     <div class="col-md-6 mb-3">
                         <div class="form-floating">
                             <label for="address"><i class="fas fa-map-marker-alt text-primary opacity-75 mr-2"></i>Address</label>
                             <input type="text" class="form-control form-control-lg @error('address') is-invalid @enderror" 
                                    id="address" name="address" value="{{ old('address') }}" placeholder="Address" required>
                             @error('address') <div class="invalid-feedback fw-medium">{{ $message }}</div> @enderror
                         </div>
                     </div>
                 </div>

                 <div class="row g-3">
                     <div class="col-md-6 mb-3">
                         <div class="form-floating">
                             <label for="date_of_birth"><i class="fas fa-calendar text-primary opacity-75 mr-2"></i>Date of Birth</label>
                             <input type="date" class="form-control form-control-lg @error('date_of_birth') is-invalid @enderror" 
                                    id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" placeholder="Date of Birth" required>
                             @error('date_of_birth') <div class="invalid-feedback fw-medium">{{ $message }}</div> @enderror
                         </div>
                     </div>

                     <div class="col-md-6 mb-3">
                         <div class="form-floating">
                             <label for="password"><i class="fas fa-lock text-primary opacity-75 mr-2"></i>Password</label>
                             <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                    id="password" name="password" placeholder="Password" required>
                             @error('password') <div class="invalid-feedback fw-medium">{{ $message }}</div> @enderror
                         </div>
                     </div>

                     <div class="col-md-6 mb-3">
                         <div class="form-floating">
                             <label for="password_confirmation"><i class="fas fa-lock text-primary opacity-75 mr-2"></i>Confirm Password</label>
                             <input type="password" class="form-control form-control-lg" 
                                    id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required>
                         </div>
                     </div>
                 </div>

                 <div class="mb-4 form-check">
                     <input type="checkbox" class="form-check-input @error('terms') is-invalid @enderror" id="terms" name="terms" required>
                     <label class="form-check-label" for="terms">
                         I agree to the <a href="#" class="text-primary text-decoration-none fw-medium">Terms and Conditions</a>
                     </label>
                     @error('terms') <div class="invalid-feedback fw-medium">{{ $message }}</div> @enderror
                 </div>

                <button type="submit" class="btn btn-primary btn-lg shadow-sm w-100" style="border-radius: 12px;">
                    <i class="fas fa-user-plus mr-3"></i>Create Account
                </button>
             </form>

             <div class="text-center mt-4">
                 <p class="mb-2">Already have an account?</p>
                 <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg shadow-sm w-100" style="border-radius: 12px;">
                     <i class="fas fa-sign-in-alt mr-3"></i>Login
                 </a>
             </div>
         </div>
    </div>
    <!-- END REGISTRATION SECTION -->

  </div> <!-- .site-wrap -->

  <!-- Scripts -->
  <script src="{{ asset('js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
