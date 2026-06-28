@extends('layouts.admin')

@section('title', 'Appointments - Admin')

@section('content')
<style>
	/* Scoped styles for Appointments page */
	.page-title h3 { font-weight: 700; }
	.section-card { border-radius: 14px; border: 1px solid rgba(0,0,0,.06); box-shadow: 0 10px 24px rgba(0,0,0,.08); }
	.table thead th { background: #f8fafc; color: #334155; border-bottom: 1px solid rgba(0,0,0,.06); }
	.table tbody tr:hover { background-color: rgba(148,163,184,.08); }
	.table-striped>tbody>tr:nth-of-type(odd)>* { --bs-table-accent-bg: rgba(0,0,0,.015); }
</style>
<div class="d-flex justify-content-between align-items-center mb-3 page-title">
	<h3 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Appointments</h3>
</div>

<div class="card section-card">
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-striped table-hover align-middle mb-0">
				<thead>
					<tr>
						<th>#</th>
						<th>Patient</th>
						<th>Hospital</th>
						<th>Type</th>
						<th>Vaccine</th>
						<th>Time</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody>
					@forelse($appointments as $index => $appointment)
						<tr>
							<td>{{ $index + 1 }}</td>
							<td>{{ optional($appointment->patient)->name }}</td>
							<td>{{ optional($appointment->hospital)->name }}</td>
							<td class="text-capitalize">{{ $appointment->type }}</td>
							<td>{{ optional($appointment->vaccineType)->name }}</td>
							<td>{{ optional($appointment->appointment_time)->format('Y-m-d H:i') }}</td>
							<td>
								<span class="badge bg-secondary text-uppercase">{{ $appointment->status }}</span>
							</td>
						</tr>
					@empty
						<tr>
							<td colspan="7" class="text-center py-4">No appointments found.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
</div>
@endsection

