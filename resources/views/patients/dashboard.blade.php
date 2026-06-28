@extends('layouts.app')

@section('title', 'Patient Dashboard - COVID-19 Vaccination System')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-tachometer-alt me-2"></i>Patient Dashboard
        </h2>
        <div class="alert alert-info">
            <i class="fas fa-user me-2"></i>
            Welcome, <strong>{{ $patient->name }}</strong>! Manage your vaccination appointments and test results.
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $appointments->count() }}</h4>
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
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $vaccinations->count() }}</h4>
                        <p class="card-text">Vaccinations</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-syringe fa-2x"></i>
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
                        <h4 class="card-title">{{ $appointments->where('status', 'pending')->count() }}</h4>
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
                        <h4 class="card-title">{{ $covidTests->count() }}</h4>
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
                    <a href="{{ route('patient.search.hospitals') }}" class="btn btn-outline-primary">
                        <i class="fas fa-search me-1"></i>Search Hospitals
                    </a>
                    <a href="{{ route('patient.appointments') }}" class="btn btn-outline-success">
                        <i class="fas fa-calendar-check me-1"></i>My Appointments
                    </a>
                    <a href="{{ route('patient.results') }}" class="btn btn-outline-info">
                        <i class="fas fa-file-medical me-1"></i>View Results
                    </a>
                    <a href="{{ route('patient.profile') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-user-edit me-1"></i>Update Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Personal Information
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-user me-2"></i>Name</span>
                        <span class="badge bg-primary">{{ $patient->name }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-envelope me-2"></i>Email</span>
                        <span class="badge bg-info">{{ $patient->email }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-phone me-2"></i>Phone</span>
                        <span class="badge bg-secondary">{{ $patient->phone }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-map-marker-alt me-2"></i>Address</span>
                        <span class="badge bg-secondary">{{ $patient->address }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-check me-2"></i>Recent Appointments
                </h5>
            </div>
            <div class="card-body">
                @if($appointments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Hospital</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($appointments->take(5) as $appointment)
                                    <tr>
                                        <td>{{ $appointment->hospital->name }}</td>
                                        <td>{{ $appointment->appointment_time->format('M d, Y') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $appointment->type == 'vaccination' ? 'success' : 'danger' }}">
                                                {{ ucfirst($appointment->type) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $appointment->status == 'pending' ? 'warning' : ($appointment->status == 'approved' ? 'success' : ($appointment->status == 'completed' ? 'info' : 'danger')) }}">
                                                {{ ucfirst($appointment->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($appointments->count() > 5)
                        <div class="text-center">
                            <a href="{{ route('patient.appointments') }}" class="btn btn-outline-primary btn-sm">
                                View All Appointments
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center text-muted">
                        <i class="fas fa-calendar-times fa-3x mb-3"></i>
                        <p>No appointments found.</p>
                        <a href="{{ route('patient.search.hospitals') }}" class="btn btn-primary">
                            Book Your First Appointment
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-syringe me-2"></i>Vaccination History
                </h5>
            </div>
            <div class="card-body">
                @if($vaccinations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Vaccine</th>
                                    <th>Date</th>
                                    <th>Dose</th>
                                    <th>Hospital</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vaccinations->take(5) as $vaccination)
                                    <tr>
                                        <td>{{ $vaccination->vaccine_type }}</td>
                                        <td>{{ $vaccination->vaccination_date->format('M d, Y') }}</td>
                                        <td>
                                            <span class="badge bg-info">Dose {{ $vaccination->dose_number }}</span>
                                        </td>
                                        <td>{{ $vaccination->hospital->name }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted">
                        <i class="fas fa-syringe fa-3x mb-3"></i>
                        <p>No vaccination records found.</p>
                        <a href="{{ route('patient.search.hospitals') }}" class="btn btn-success">
                            Book Vaccination
                        </a>
                    </div>
                @endif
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
                @if($appointments->where('status', 'pending')->count() > 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-clock me-2"></i>
                        <strong>{{ $appointments->where('status', 'pending')->count() }}</strong> appointment(s) are pending approval.
                        <a href="{{ route('patient.appointments') }}" class="alert-link">View details</a>
                    </div>
                @endif
                
                @if($covidTests->count() > 0)
                    <div class="alert alert-info">
                        <i class="fas fa-virus me-2"></i>
                        <strong>{{ $covidTests->count() }}</strong> COVID test(s) have been conducted.
                        <a href="{{ route('patient.results') }}" class="alert-link">View results</a>
                    </div>
                @endif
                
                @if($vaccinations->count() > 0)
                    <div class="alert alert-success">
                        <i class="fas fa-syringe me-2"></i>
                        <strong>{{ $vaccinations->count() }}</strong> vaccination(s) have been completed.
                        <a href="{{ route('patient.results') }}" class="alert-link">View details</a>
                    </div>
                @endif
                
                @if($appointments->where('status', 'pending')->count() == 0 && $covidTests->count() == 0 && $vaccinations->count() == 0)
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Welcome! Start by booking your first vaccination appointment.
                        <a href="{{ route('patient.search.hospitals') }}" class="alert-link">Search hospitals</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection