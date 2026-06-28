@extends('layouts.app')

@section('title', 'My Results - COVID-19 Vaccination System')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-file-medical me-2"></i>My Results
        </h2>
    </div>
</div>

<div class="row">
    <!-- Vaccination Results -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="fas fa-syringe me-2"></i>Vaccination Records
                    <span class="badge bg-light text-dark ms-2">{{ $vaccinations->count() }}</span>
                </h5>
            </div>
            <div class="card-body">
                @if($vaccinations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-success">
                                <tr>
                                    <th>Vaccine</th>
                                    <th>Date</th>
                                    <th>Dose</th>
                                    <th>Hospital</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vaccinations as $vaccination)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $vaccination->vaccine_type }}</strong>
                                                @if($vaccination->vaccineType)
                                                    <br>
                                                    <small class="text-muted">{{ $vaccination->vaccineType->description }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $vaccination->vaccination_date->format('M d, Y') }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $vaccination->vaccination_date->format('h:i A') }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">Dose {{ $vaccination->dose_number }}</span>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $vaccination->hospital->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $vaccination->hospital->location }}</small>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-syringe fa-3x mb-3"></i>
                        <h6>No vaccination records found</h6>
                        <p>You haven't received any vaccinations yet.</p>
                        <a href="{{ route('patient.search.hospitals') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-calendar-plus me-1"></i>Book Vaccination
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- COVID Test Results -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">
                    <i class="fas fa-virus me-2"></i>COVID Test Results
                    <span class="badge bg-light text-dark ms-2">{{ $covidTests->count() }}</span>
                </h5>
            </div>
            <div class="card-body">
                @if($covidTests->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-danger">
                                <tr>
                                    <th>Test Type</th>
                                    <th>Date</th>
                                    <th>Result</th>
                                    <th>Hospital</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($covidTests as $test)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $test->test_type }}</strong>
                                                <br>
                                                <small class="text-muted">Test Date: {{ $test->test_date->format('M d, Y') }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            @if($test->result_date)
                                                <div>
                                                    <strong>{{ $test->result_date->format('M d, Y') }}</strong>
                                                    <br>
                                                    <small class="text-muted">Result Date</small>
                                                </div>
                                            @else
                                                <span class="text-muted">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($test->result == 'positive')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-plus me-1"></i>Positive
                                                </span>
                                            @elseif($test->result == 'negative')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-minus me-1"></i>Negative
                                                </span>
                                            @elseif($test->result == 'pending')
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">Not Available</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $test->hospital->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $test->hospital->location }}</small>
                                            </div>
                                        </td>
                                    </tr>
                                    @if($test->notes)
                                        <tr>
                                            <td colspan="4">
                                                <div class="alert alert-info mb-0">
                                                    <i class="fas fa-sticky-note me-1"></i>
                                                    <strong>Notes:</strong> {{ $test->notes }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-virus fa-3x mb-3"></i>
                        <h6>No COVID test results found</h6>
                        <p>You haven't taken any COVID tests yet.</p>
                        <a href="{{ route('patient.search.hospitals') }}" class="btn btn-danger btn-sm">
                            <i class="fas fa-calendar-plus me-1"></i>Book COVID Test
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <i class="fas fa-syringe fa-2x mb-2"></i>
                <h4>{{ $vaccinations->count() }}</h4>
                <p class="mb-0">Total Vaccinations</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <i class="fas fa-virus fa-2x mb-2"></i>
                <h4>{{ $covidTests->count() }}</h4>
                <p class="mb-0">Total Tests</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x mb-2"></i>
                <h4>{{ $covidTests->where('result', 'pending')->count() }}</h4>
                <p class="mb-0">Pending Results</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <i class="fas fa-plus fa-2x mb-2"></i>
                <h4>{{ $covidTests->where('result', 'positive')->count() }}</h4>
                <p class="mb-0">Positive Cases</p>
            </div>
        </div>
    </div>
</div>

<!-- Health Guidelines -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-shield-alt me-2"></i>Health Guidelines
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-syringe text-success me-2"></i>Vaccination Guidelines</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Keep your vaccination card safe</li>
                            <li><i class="fas fa-check text-success me-2"></i>Follow up with booster doses as recommended</li>
                            <li><i class="fas fa-check text-success me-2"></i>Monitor for any side effects</li>
                            <li><i class="fas fa-check text-success me-2"></i>Continue following safety protocols</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-virus text-danger me-2"></i>COVID-19 Safety Guidelines</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-mask text-primary me-2"></i>Wear masks in crowded places</li>
                            <li><i class="fas fa-hands-wash text-warning me-2"></i>Wash hands frequently</li>
                            <li><i class="fas fa-thermometer-half text-danger me-2"></i>Monitor for symptoms</li>
                            <li><i class="fas fa-home text-info me-2"></i>Stay home if feeling unwell</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Download Certificate -->
@if($vaccinations->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-download me-2"></i>Download Certificate
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Vaccination Certificate:</strong> You can download your vaccination certificate for travel or other purposes.
                </div>
                <button class="btn btn-primary" onclick="downloadCertificate()">
                    <i class="fas fa-download me-1"></i>Download Vaccination Certificate
                </button>
            </div>
        </div>
    </div>
</div>
@endif

<script>
function downloadCertificate() {
    // This would typically generate and download a PDF certificate
    alert('Certificate download functionality will be implemented here.');
}
</script>
@endsection
