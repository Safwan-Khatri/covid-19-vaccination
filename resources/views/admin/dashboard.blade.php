@extends('layouts.admin')

@section('title', 'Admin Dashboard - COVID-19 Vaccination System')

@section('content')
<style>
    /* Scoped styles for admin dashboard only */
    .dashboard-wrapper { --gap: 1rem; }
    .metric-card {
        border: none;
        border-radius: 14px;
        color: #fff;
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        overflow: hidden;
        position: relative;
    }
    .metric-card .card-body { padding: 1.1rem 1.25rem; }
    .metric-icon {
        width: 44px; height: 44px;
        border-radius: 12px;
        display: grid; place-items: center;
        background: rgba(255,255,255,.18);
        box-shadow: inset 0 0 0 1px rgba(255,255,255,.22);
    }
    .metric-title { margin: 0; font-size: 1rem; opacity: .95; }
    .metric-value { margin: 0; font-weight: 700; font-size: 1.75rem; }
    .metric-blue { background: linear-gradient(135deg,#2563eb 0%,#0ea5e9 100%); }
    .metric-green { background: linear-gradient(135deg,#16a34a 0%,#22c55e 100%); }
    .metric-cyan { background: linear-gradient(135deg,#0891b2 0%,#06b6d4 100%); }
    .metric-amber { background: linear-gradient(135deg,#f59e0b 0%,#fbbf24 100%); }
    .metric-red { background: linear-gradient(135deg,#ef4444 0%,#f87171 100%); }
    .metric-gray { background: linear-gradient(135deg,#4b5563 0%,#6b7280 100%); }

    .section-card { border-radius: 14px; border: 1px solid rgba(0,0,0,.06); box-shadow: 0 10px 24px rgba(0,0,0,.08); }
    .section-card .card-header { background: #fff; border-bottom-color: rgba(0,0,0,.06); }

    .quick-actions .btn { border-width: 2px; padding: .7rem .9rem; border-radius: 10px; }
    .quick-actions .btn:hover { transform: translateY(-1px); box-shadow: 0 10px 18px rgba(0,0,0,.08); }

    .system-list .list-group-item { border: none; border-bottom: 1px dashed rgba(0,0,0,.12); }
    .system-list .list-group-item:last-child { border-bottom: none; }

    @media (max-width: 991.98px) {
        .metric-value { font-size: 1.4rem; }
        .metric-icon { width: 40px; height: 40px; }
    }
</style>
<div class="row dashboard-wrapper">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
        </h2>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="card metric-card metric-blue">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="metric-title">Total Patients</p>
                        <p class="metric-value">{{ $totalPatients }}</p>
                    </div>
                    <div class="metric-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card metric-card metric-green">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="metric-title">Total Hospitals</p>
                        <p class="metric-value">{{ $totalHospitals }}</p>
                    </div>
                    <div class="metric-icon">
                        <i class="fas fa-hospital"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card metric-card metric-cyan">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="metric-title">Total Appointments</p>
                        <p class="metric-value">{{ $totalAppointments }}</p>
                    </div>
                    <div class="metric-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card metric-card metric-amber">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="metric-title">Total Vaccinations</p>
                        <p class="metric-value">{{ $totalVaccinations }}</p>
                    </div>
                    <div class="metric-icon">
                        <i class="fas fa-syringe"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-md-6">
        <div class="card metric-card metric-red">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="metric-title">COVID Tests</p>
                        <p class="metric-value">{{ $totalTests }}</p>
                    </div>
                    <div class="metric-icon">
                        <i class="fas fa-virus"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card metric-card metric-gray">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="metric-title">Pending Hospitals</p>
                        <p class="metric-value">{{ $pendingHospitals }}</p>
                    </div>
                    <div class="metric-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card section-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-tasks me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2 quick-actions">
                    <a href="{{ route('admin.patients') }}" class="btn btn-outline-primary">
                        <i class="fas fa-users me-1"></i>Manage Patients
                    </a>
                    <a href="{{ route('admin.hospitals') }}" class="btn btn-outline-success">
                        <i class="fas fa-hospital me-1"></i>Manage Hospitals
                    </a>
                    <a href="{{ route('admin.appointments') }}" class="btn btn-outline-info">
                        <i class="fas fa-calendar-check me-1"></i>View Appointments
                    </a>
                    <a href="{{ route('admin.covid.tests') }}" class="btn btn-outline-danger">
                        <i class="fas fa-virus me-1"></i>COVID Test Reports
                    </a>
                    <a href="{{ route('admin.reports') }}" class="btn btn-outline-warning">
                        <i class="fas fa-chart-bar me-1"></i>Generate Reports
                    </a>
                    <a href="{{ route('admin.vaccine.availability') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-syringe me-1"></i>Vaccine Availability
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card section-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>System Information
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush system-list">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-calendar me-2"></i>Current Date</span>
                        <span class="badge bg-primary">{{ now()->format('M d, Y') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-clock me-2"></i>Current Time</span>
                        <span class="badge bg-info">{{ now()->format('H:i:s') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-user-shield me-2"></i>Admin Status</span>
                        <span class="badge bg-success">Active</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-database me-2"></i>System Status</span>
                        <span class="badge bg-success">Online</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row mt-2">
    <div class="col-12">
        <div class="card section-card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Recent Alerts
                </h5>
            </div>
            <div class="card-body">
                @if($pendingHospitals > 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-clock me-2"></i>
                        <strong>{{ $pendingHospitals }}</strong> hospital(s) are waiting for approval.
                        <a href="{{ route('admin.hospitals') }}" class="alert-link">Review now</a>
                    </div>
                @endif
                
                @if($totalAppointments > 0)
                    <div class="alert alert-info">
                        <i class="fas fa-calendar-check me-2"></i>
                        <strong>{{ $totalAppointments }}</strong> appointment(s) have been scheduled.
                        <a href="{{ route('admin.appointments') }}" class="alert-link">View details</a>
                    </div>
                @endif
                
                @if($totalTests > 0)
                    <div class="alert alert-danger">
                        <i class="fas fa-virus me-2"></i>
                        <strong>{{ $totalTests }}</strong> COVID test(s) have been conducted.
                        <a href="{{ route('admin.covid.tests') }}" class="alert-link">View reports</a>
                    </div>
                @endif
                
                @if($pendingHospitals == 0 && $totalAppointments == 0 && $totalTests == 0)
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