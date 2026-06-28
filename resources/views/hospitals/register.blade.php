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
      justify-content: flex-start;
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
        <div class="col-lg-5 login-left d-none d-lg-flex flex-column">
            <i class="fas fa-hospital"></i>
            <h2>COVID-19</h2>
            <h4>Vaccination System</h4>
            <div class="feature"><i class="fas fa-user-shield"></i> Secure Patient Records</div>
            <div class="feature"><i class="fas fa-hospital-user"></i> Hospital Management</div>
            <div class="feature"><i class="fas fa-notes-medical"></i> Vaccination Tracking</div>
        </div>
        
         <!-- Right Section -->
         <div class="col-lg-7 login-right">
             <div class="text-center mb-4">
                 <h3>Registration</h3>
             </div>

            @if(session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

             <form method="POST" action="{{ route('hospital.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label fw-medium">Hospital Name <span class="text-danger">*</span></label>
                                    <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Enter hospital name" minlength="2" maxlength="255" pattern="^[A-Za-z0-9&(),./’' -]{2,255}$" title="Use letters, numbers and common punctuation only">
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="email" class="form-label fw-medium">Email Address <span class="text-danger">*</span></label>
                                    <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Enter email address" maxlength="255" inputmode="email" pattern="^[^\s@]+@[^\s@]+\.[^\s@]+$" title="Enter a valid email address">
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="password" class="form-label fw-medium">Password <span class="text-danger">*</span></label>
                                    <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Create password">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="password-confirm" class="form-label fw-medium">Confirm Password <span class="text-danger">*</span></label>
                                    <input id="password-confirm" type="password" class="form-control form-control-lg" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm password">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="phone" class="form-label fw-medium">Phone Number <span class="text-danger">*</span></label>
                                    <input id="phone" type="tel" class="form-control form-control-lg @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required placeholder="Enter phone number">
                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="address" class="form-label fw-medium">Address <span class="text-danger">*</span></label>
                                    <textarea id="address" class="form-control form-control-lg @error('address') is-invalid @enderror" name="address" rows="2" required placeholder="Enter hospital address">{{ old('address') }}</textarea>
                                    @error('address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="city" class="form-label fw-medium">City <span class="text-danger">*</span></label>
                                    <input id="city" type="text" class="form-control form-control-lg @error('city') is-invalid @enderror" name="city" value="{{ old('city') }}" required placeholder="Enter city">
                                    @error('city')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="state" class="form-label fw-medium">State <span class="text-danger">*</span></label>
                                    <input id="state" type="text" class="form-control form-control-lg @error('state') is-invalid @enderror" name="state" value="{{ old('state') }}" required placeholder="Enter state">
                                    @error('state')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label for="pincode" class="form-label fw-medium">PIN Code <span class="text-danger">*</span></label>
                            <input id="pincode" type="text" class="form-control form-control-lg @error('pincode') is-invalid @enderror" name="pincode" value="{{ old('pincode') }}" required placeholder="Enter PIN code">
                            @error('pincode')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <div class="form-check">
                                <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" {{ old('terms') ? 'checked' : '' }} required>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="#" class="text-success fw-medium">Terms and Conditions</a>
                                </label>
                                @error('terms')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> After registration, your hospital account will be reviewed by the administrator. 
                            You will be notified once your account is approved.
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm w-100"  style="border-radius: 12px;">
                                <i class="fas fa-hospital mr-3"></i>Register Hospital
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <p class="mb-2">Already have an account?</p>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg shadow-sm w-100" style="border-radius: 12px;">
                                <i class="fas fa-sign-in-alt mr-3"></i>Login
                            </a>
                        </div>
                    </form>

            
         </div>
    </div>
    <!-- END REGISTRATION SECTION -->

  </div> <!-- .site-wrap -->

  <!-- Scripts -->
  <script src="{{ asset('js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>

