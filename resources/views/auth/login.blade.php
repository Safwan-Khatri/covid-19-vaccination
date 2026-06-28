<!doctype html>
<html lang="en">

<head>
  <title>Login - COVID-19 Vaccination System</title>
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
      max-width: 1100px;
      width: 95%;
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

    .register-options .btn {
      border-radius: 12px;
      font-weight: 600;
      padding: 14px;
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

    <!-- LOGIN SECTION -->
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
          <h3>Welcome Back</h3>
          <p class="text-muted">Login for Patients, Hospitals & Administrators</p>
        </div>

        <!-- Alert Example -->
        @if(session('admin_access'))
        <div class="alert alert-warning d-flex align-items-center">
          <i class="fas fa-user-shield me-2"></i>
          <span>Admin Access Required: Please login with admin credentials.</span>
        </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label fw-bold"><i class="fas fa-user me-2 text-primary"></i>Username or Email</label>
            <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
              value="{{ old('username') }}" required autofocus>
            @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold"><i class="fas fa-lock me-2 text-primary"></i>Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="remember" name="remember">
              <label class="form-check-label" for="remember">Remember me</label>
            </div>
            <a href="#" class="text-primary fw-bold small-text">Forgot password?</a>
          </div>

          <button type="submit" class="btn btn-primary btn-custom w-100 mb-4">
            <i class="fas fa-sign-in-alt me-2"></i>Sign In
          </button>
        </form>

        <!-- Register Options -->
        <div class="text-center">
          <p class="fw-medium">Don't have an account?</p>
          <div class="row register-options g-2">
            <div class="col-12">
              <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">
                <i class="fas fa-user-plus me-2"></i>Register
              </a>
            </div>
            
          </div>
        </div>

        <p class="small-text text-center text-muted mt-4">
          By logging in, you agree to our
          <a href="#" class="fw-bold text-decoration-none">Terms</a> &
          <a href="#" class="fw-bold text-decoration-none">Privacy Policy</a>
        </p>
      </div>
    </div>
    <!-- END LOGIN SECTION -->

  </div> <!-- .site-wrap -->

  <!-- Scripts -->
  <script src="{{ asset('js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('js/main.js') }}"></script>
</body>

</html>
