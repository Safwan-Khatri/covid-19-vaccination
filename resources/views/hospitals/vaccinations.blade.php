@extends('layouts.app')

@section('title', 'Hospital Vaccinations')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-syringe me-2"></i>Vaccinations</h4>
            </div>
            <div class="card-body">
                @if(isset($vaccinations) && $vaccinations->count())
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Vaccine</th>
                                <th>Dose</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vaccinations as $vaccination)
                            <tr>
                                <td>{{ $vaccination->id }}</td>
                                <td>{{ optional($vaccination->patient)->name }}</td>
                                <td>{{ $vaccination->vaccine_type ?? optional($vaccination->vaccineType)->name }}</td>
                                <td>{{ $vaccination->dose_number ?? '-' }}</td>
                                <td>{{ $vaccination->vaccination_date?->format('Y-m-d') ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="mb-0">No vaccination records found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection


