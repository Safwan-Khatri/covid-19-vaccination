@extends('layouts.app')

@section('title', 'Hospital Appointments')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Appointments</h4>
            </div>
            <div class="card-body">
                @if(isset($appointments) && $appointments->count())
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Type</th>
               
                                <th>Vaccine Type</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($appointments as $appointment)
                            <tr>
                                <td>{{ $appointment->id }}</td>
                                <td>{{ optional($appointment->patient)->name }}</td>
                                <td class="text-capitalize">{{ $appointment->type }}</td>
                                <td>{{ optional($appointment->vaccineType)->name ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d H:i') }}</td>
                                <td>
                                    <span class="badge bg-{{ $appointment->status === 'pending' ? 'warning' : ($appointment->status === 'approved' ? 'info' : ($appointment->status === 'completed' ? 'success' : 'secondary')) }}">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('hospital.appointments.status', $appointment) }}" class="d-flex gap-2">
                                        @csrf
                                        @if(in_array($appointment->status, ['approved','rejected']))
                                            <select class="form-select form-select-sm" disabled>
                                                <option value="{{ $appointment->status }}" selected>{{ ucfirst($appointment->status) }}</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-outline-primary" disabled>
                                                Update
                                            </button>
                                        @else
                                            <select name="status" class="form-select form-select-sm" required>
                                                <option value="pending" {{ $appointment->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="approved" {{ $appointment->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="rejected" {{ $appointment->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                <option value="completed" {{ $appointment->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                Update
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="mb-0">No appointments found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection


