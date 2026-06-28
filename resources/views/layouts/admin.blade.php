<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>@yield('title', 'Admin - COVID-19 System')</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
	<style>
		.sidebar {
			min-height: 100vh;
			background-color: #212529;
			color: #fff;
		}
		.sidebar a {
			color: #adb5bd;
			text-decoration: none;
			display: block;
			padding: .5rem 1rem;
		}
		.sidebar a.active,
		.sidebar a:hover { color: #fff; background-color: rgba(255,255,255,.1); }
		.brand { color: #ffc107; font-weight: 700; }
	</style>
</head>

<body>
	<nav class="navbar navbar-dark bg-dark">
		<div class="container-fluid">
			<span class="navbar-brand mb-0 h1">
				<i class="fas fa-user-shield me-2"></i><span class="brand">Admin Panel</span>
			</span>
			<div class="d-flex align-items-center">
				<a class="btn btn-sm btn-outline-light me-2" href="/covid_home">
					<i class="fas fa-home me-1"></i>Site
				</a>
				<form method="POST" action="{{ route('logout') }}" class="d-inline">
					@csrf
					<button type="submit" class="btn btn-sm btn-warning">
						<i class="fas fa-sign-out-alt me-1"></i>Logout
					</button>
				</form>
			</div>
		</div>
	</nav>

	<div class="container-fluid">
		<div class="row">
			<aside class="col-md-2 sidebar py-3">
				<div class="px-3 mb-3"><small class="text-muted">Navigation</small></div>
				<a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
					<i class="fas fa-tachometer-alt me-2"></i>Dashboard
				</a>
				<a href="{{ route('admin.patients') }}" class="{{ request()->routeIs('admin.patients') ? 'active' : '' }}">
					<i class="fas fa-users me-2"></i>Patients
				</a>
				<a href="{{ route('admin.hospitals') }}" class="{{ request()->routeIs('admin.hospitals') ? 'active' : '' }}">
					<i class="fas fa-hospital me-2"></i>Hospitals
				</a>
				<a href="{{ route('admin.appointments') }}" class="{{ request()->routeIs('admin.appointments') ? 'active' : '' }}">
					<i class="fas fa-calendar-check me-2"></i>Appointments
				</a>
				<a href="{{ route('admin.covid.tests') }}" class="{{ request()->routeIs('admin.covid.tests') ? 'active' : '' }}">
					<i class="fas fa-virus me-2"></i>COVID Tests
				</a>
				<a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">
					<i class="fas fa-chart-bar me-2"></i>Reports
				</a>
				<a href="{{ route('admin.vaccine.availability') }}" class="{{ request()->routeIs('admin.vaccine.availability') ? 'active' : '' }}">
					<i class="fas fa-syringe me-2"></i>Vaccine Availability
				</a>
			</aside>
			<main class="col-md-10 py-4">
				@if(session('success'))
					<div class="alert alert-success alert-dismissible fade show" role="alert">
						{{ session('success') }}
						<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
					</div>
				@endif
				@if($errors->any())
					<div class="alert alert-danger alert-dismissible fade show" role="alert">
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
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

