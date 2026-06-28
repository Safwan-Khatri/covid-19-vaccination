@extends('layouts.app')

@section('title', 'My Appointments - COVID-19 Vaccination System')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-calendar-check me-2"></i>My Appointments
        </h2>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Appointment History
                    <span class="badge bg-primary ms-2">{{ $appointments->count() }}</span>
                </h5>
            </div>
            <div class="card-body">
                @if($appointments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="fas fa-hospital me-1"></i>Hospital</th>
                                    <th><i class="fas fa-calendar me-1"></i>Date & Time</th>
                                    <th><i class="fas fa-syringe me-1"></i>Type</th>
                                    <th><i class="fas fa-info-circle me-1"></i>Status</th>
                                    <th><i class="fas fa-cogs me-1"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($appointments as $appointment)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $appointment->hospital->name }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $appointment->hospital->location }}
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $appointment->appointment_time->format('M d, Y') }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i>{{ $appointment->appointment_time->format('h:i A') }}
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            @if($appointment->type == 'vaccination')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-syringe me-1"></i>Vaccination
                                                </span>
                                                @if($appointment->vaccineType)
                                                    <br>
                                                    <small class="text-muted">{{ $appointment->vaccineType->name }}</small>
                                                @endif
                                            @else
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-virus me-1"></i>COVID Test
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($appointment->status == 'pending')
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </span>
                                            @elseif($appointment->status == 'approved')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>Approved
                                                </span>
                                            @elseif($appointment->status == 'completed')
                                                <span class="badge bg-info">
                                                    <i class="fas fa-check-double me-1"></i>Completed
                                                </span>
                                            @elseif($appointment->status == 'rejected')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times me-1"></i>Rejected
                                                </span>
                                            @elseif($appointment->status == 'cancelled')
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-ban me-1"></i>Cancelled
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-outline-primary btn-sm" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#appointmentDetailsModal{{ $appointment->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                @if($appointment->status == 'pending')
                                                    <button type="button" class="btn btn-outline-danger btn-sm"
                                                            onclick="cancelAppointment({{ $appointment->id }})">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    <!-- Appointment Details Modal -->
                                    <div class="modal fade" id="appointmentDetailsModal{{ $appointment->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="fas fa-calendar-check me-2"></i>Appointment Details
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <h6><i class="fas fa-hospital me-1"></i>Hospital Information</h6>
                                                            <p><strong>Name:</strong> {{ $appointment->hospital->name }}</p>
                                                            <p><strong>Location:</strong> {{ $appointment->hospital->location }}</p>
                                                            <p><strong>Address:</strong> {{ $appointment->hospital->address }}</p>
                                                            <p><strong>Phone:</strong> {{ $appointment->hospital->phone }}</p>
                                                            <p><strong>Email:</strong> {{ $appointment->hospital->email }}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h6><i class="fas fa-calendar me-1"></i>Appointment Details</h6>
                                                            <p><strong>Date:</strong> {{ $appointment->appointment_time->format('M d, Y') }}</p>
                                                            <p><strong>Time:</strong> {{ $appointment->appointment_time->format('h:i A') }}</p>
                                                            <p><strong>Type:</strong> 
                                                                @if($appointment->type == 'vaccination')
                                                                    <span class="badge bg-success">Vaccination</span>
                                                                @else
                                                                    <span class="badge bg-danger">COVID Test</span>
                                                                @endif
                                                            </p>
                                                            @if($appointment->vaccineType)
                                                                <p><strong>Vaccine:</strong> {{ $appointment->vaccineType->name }}</p>
                                                            @endif
                                                            <p><strong>Status:</strong> 
                                                                @if($appointment->status == 'pending')
                                                                    <span class="badge bg-warning">Pending</span>
                                                                @elseif($appointment->status == 'approved')
                                                                    <span class="badge bg-success">Approved</span>
                                                                @elseif($appointment->status == 'completed')
                                                                    <span class="badge bg-info">Completed</span>
                                                                @elseif($appointment->status == 'rejected')
                                                                    <span class="badge bg-danger">Rejected</span>
                                                                @elseif($appointment->status == 'cancelled')
                                                                    <span class="badge bg-secondary">Cancelled</span>
                                                                @endif
                                                            </p>
                                                        </div>
                                                    </div>
                                                    @if($appointment->notes)
                                                        <div class="mt-3">
                                                            <h6><i class="fas fa-sticky-note me-1"></i>Notes</h6>
                                                            <p>{{ $appointment->notes }}</p>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                        <i class="fas fa-times me-1"></i>Close
                                                    </button>
                                                    @if($appointment->status == 'pending')
                                                        <button type="button" class="btn btn-danger"
                                                                onclick="cancelAppointment({{ $appointment->id }})">
                                                            <i class="fas fa-times me-1"></i>Cancel Appointment
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-calendar-times fa-4x mb-3"></i>
                        <h5>No appointments found</h5>
                        <p>You haven't booked any appointments yet.</p>
                        <a href="{{ route('patient.search.hospitals') }}" class="btn btn-primary">
                            <i class="fas fa-calendar-plus me-1"></i>Book Your First Appointment
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function cancelAppointment(appointmentId) {
    if (confirm('Are you sure you want to cancel this appointment?')) {
        // Here you would typically make an AJAX call to cancel the appointment
        // For now, we'll just show an alert
        alert('Appointment cancellation functionality will be implemented here.');
    }
}
</script>
@endsection
