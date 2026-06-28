@extends('layouts.app')

@section('title', 'Hospital Dashboard - COVID-19 Vaccination System')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-tachometer-alt me-2"></i>Hospital Dashboard
        </h2>
        <div class="alert alert-info">
            <i class="fas fa-hospital me-2"></i>
            Welcome, <strong>{{ $hospital->name }}</strong>! Manage your vaccination and testing services.
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $totalPatients }}</h4>
                        <p class="card-text">Total Patients</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $totalAppointments }}</h4>
                        <p class="card-text">Total Appointments</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $pendingAppointments }}</h4>
                        <p class="card-text">Pending Appointments</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $totalTests }}</h4>
                        <p class="card-text">COVID Tests</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-virus fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-tasks me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('hospital.patients') }}" class="btn btn-outline-primary">
                        <i class="fas fa-users me-1"></i>View Patients
                    </a>
                    <a href="{{ route('hospital.appointments') }}" class="btn btn-outline-success">
                        <i class="fas fa-calendar-check me-1"></i>Manage Appointments
                    </a>
                    <a href="{{ route('hospital.covid.tests') }}" class="btn btn-outline-danger">
                        <i class="fas fa-virus me-1"></i>COVID Test Results
                    </a>
                    <a href="{{ route('hospital.vaccinations') }}" class="btn btn-outline-info">
                        <i class="fas fa-syringe me-1"></i>Vaccination Records
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Hospital Information
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-hospital me-2"></i>Hospital Name</span>
                        <span class="badge bg-primary">{{ $hospital->name }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-map-marker-alt me-2"></i>Location</span>
                        <span class="badge bg-info">{{ $hospital->location }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-phone me-2"></i>Phone</span>
                        <span class="badge bg-secondary">{{ $hospital->phone }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-envelope me-2"></i>Email</span>
                        <span class="badge bg-secondary">{{ $hospital->email }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-check-circle me-2"></i>Status</span>
                        @if($hospital->is_approved)
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-warning">Pending Approval</span>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Recent Notifications
                </h5>
            </div>
            <div class="card-body">
                @if($pendingAppointments > 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-clock me-2"></i>
                        <strong>{{ $pendingAppointments }}</strong> appointment(s) are waiting for your approval.
                        <a href="{{ route('hospital.appointments') }}" class="alert-link">Review now</a>
                    </div>
                @endif
                
                @if($totalAppointments > 0)
                    <div class="alert alert-info">
                        <i class="fas fa-calendar-check me-2"></i>
                        <strong>{{ $totalAppointments }}</strong> appointment(s) have been scheduled.
                        <a href="{{ route('hospital.appointments') }}" class="alert-link">View details</a>
                    </div>
                @endif
                
                @if($totalTests > 0)
                    <div class="alert alert-danger">
                        <i class="fas fa-virus me-2"></i>
                        <strong>{{ $totalTests }}</strong> COVID test(s) have been conducted.
                        <a href="{{ route('hospital.covid.tests') }}" class="alert-link">View results</a>
                    </div>
                @endif
                
                @if($pendingAppointments == 0 && $totalAppointments == 0 && $totalTests == 0)
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        All systems are running smoothly. No pending actions required.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection