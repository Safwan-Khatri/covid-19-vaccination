@extends('layouts.app')

@section('title', 'Search Hospitals - COVID-19 Vaccination System')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-search me-2"></i>Search Hospitals
        </h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-filter me-2"></i>Search Filters
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('patient.search.hospitals') }}">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-hospital me-1"></i>Hospital Name
                            </label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="{{ request('name') }}" placeholder="Enter hospital name">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="location" class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i>Location
                            </label>
                            <input type="text" class="form-control" id="location" name="location" 
                                   value="{{ request('location') }}" placeholder="Enter city or location">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-1"></i>Search
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-hospital me-2"></i>Available Hospitals
                    <span class="badge bg-primary ms-2">{{ $hospitals->count() }}</span>
                </h5>
            </div>
            <div class="card-body">
                @if($hospitals->count() > 0)
                    <div class="row">
                        @foreach($hospitals as $hospital)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-hospital fa-2x text-primary me-3"></i>
                                            <div>
                                                <h5 class="card-title mb-1">{{ $hospital->name }}</h5>
                                                <p class="card-text text-muted mb-0">
                                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $hospital->location }}
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <p class="card-text">
                                                <i class="fas fa-map-marker-alt me-1"></i>
                                                <strong>Address:</strong><br>
                                                {{ $hospital->address }}
                                            </p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <div class="row text-center">
                                                <div class="col-6">
                                                    <div class="border-end">
                                                        <i class="fas fa-phone text-success"></i>
                                                        <br>
                                                        <small class="text-muted">Phone</small>
                                                        <br>
                                                        <strong>{{ $hospital->phone }}</strong>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <i class="fas fa-envelope text-info"></i>
                                                    <br>
                                                    <small class="text-muted">Email</small>
                                                    <br>
                                                    <strong>{{ $hospital->email }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="d-grid gap-2">
                                            <button type="button" class="btn btn-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#bookAppointmentModal{{ $hospital->id }}">
                                                <i class="fas fa-calendar-plus me-1"></i>Book Appointment
                                            </button>
                                            <a href="#" class="btn btn-outline-secondary btn-sm">
                                                <i class="fas fa-info-circle me-1"></i>View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Book Appointment Modal -->
                            <div class="modal fade" id="bookAppointmentModal{{ $hospital->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">
                                                <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST" action="{{ route('patient.book.appointment', $hospital) }}">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        <i class="fas fa-hospital me-1"></i>Hospital
                                                    </label>
                                                    <input type="text" class="form-control" value="{{ $hospital->name }}" readonly>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="type" class="form-label">
                                                        <i class="fas fa-syringe me-1"></i>Appointment Type
                                                    </label>
                                                    <select class="form-select" id="type" name="type" required>
                                                        <option value="">Select Type</option>
                                                        <option value="vaccination">Vaccination</option>
                                                        <option value="test">COVID Test</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3" id="vaccineTypeDiv" style="display: none;">
                                                    <label for="vaccine_type_id" class="form-label">
                                                        <i class="fas fa-syringe me-1"></i>Vaccine Type
                                                    </label>
                                                    <select class="form-select" id="vaccine_type_id" name="vaccine_type_id">
                                                        <option value="">Select Vaccine</option>
                                                        @foreach(\App\Models\VaccineType::where('is_available', true)->get() as $vaccine)
                                                            <option value="{{ $vaccine->id }}">{{ $vaccine->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="appointment_time" class="form-label">
                                                        <i class="fas fa-calendar me-1"></i>Appointment Date & Time
                                                    </label>
                                                    <input type="datetime-local" class="form-control" 
                                                           id="appointment_time" name="appointment_time" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="notes" class="form-label">
                                                        <i class="fas fa-sticky-note me-1"></i>Notes (Optional)
                                                    </label>
                                                    <textarea class="form-control" id="notes" name="notes" rows="3" 
                                                              placeholder="Any special requirements or notes..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    <i class="fas fa-times me-1"></i>Cancel
                                                </button>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-calendar-plus me-1"></i>Book Appointment
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-hospital fa-4x mb-3"></i>
                        <h5>No hospitals found</h5>
                        <p>Try adjusting your search criteria or check back later for new hospitals.</p>
                        <a href="{{ route('patient.search.hospitals') }}" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Clear Filters
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const vaccineTypeDiv = document.getElementById('vaccineTypeDiv');
    const vaccineTypeSelect = document.getElementById('vaccine_type_id');
    
    typeSelect.addEventListener('change', function() {
        if (this.value === 'vaccination') {
            vaccineTypeDiv.style.display = 'block';
            vaccineTypeSelect.required = true;
        } else {
            vaccineTypeDiv.style.display = 'none';
            vaccineTypeSelect.required = false;
        }
    });
});
</script>
@endsection
