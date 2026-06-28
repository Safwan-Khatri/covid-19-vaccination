@extends('layouts.admin')

@section('title', 'Reports - Admin')

@section('content')
<style>
	/* Scoped styles for Reports page */
	.page-title h3 { font-weight: 700; }
	.section-card { border-radius: 14px; border: 1px solid rgba(0,0,0,.06); box-shadow: 0 10px 24px rgba(0,0,0,.08); }
	.table thead th { background: #f8fafc; color: #334155; border-bottom: 1px solid rgba(0,0,0,.06); }
	.table tbody tr:hover { background-color: rgba(148,163,184,.08); }
	.table-striped>tbody>tr:nth-of-type(odd)>* { --bs-table-accent-bg: rgba(0,0,0,.015); }
</style>
<div class="d-flex justify-content-between align-items-center mb-3 page-title">
	<h3 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Reports</h3>
</div>

<div class="card mb-3 section-card">
	<div class="card-body">
		<form class="row g-3" method="GET" action="{{ route('admin.reports') }}">
			<div class="col-md-3">
				<label class="form-label">Type</label>
				<select name="type" class="form-select">
					<option value="daily" {{ ($reportType ?? 'daily') === 'daily' ? 'selected' : '' }}>Daily</option>
					<option value="weekly" {{ ($reportType ?? '') === 'weekly' ? 'selected' : '' }}>Weekly</option>
					<option value="monthly" {{ ($reportType ?? '') === 'monthly' ? 'selected' : '' }}>Monthly</option>
				</select>
			</div>
			<div class="col-md-3">
				<label class="form-label">Date</label>
				<input type="date" name="date" value="{{ $date ?? now()->format('Y-m-d') }}" class="form-control">
			</div>
			<div class="col-md-3 align-self-end">
				<button class="btn btn-primary"><i class="fas fa-filter me-1"></i>Filter</button>
				<a href="{{ route('admin.reports.export', request()->all()) }}" class="btn btn-outline-secondary"><i class="fas fa-file-export me-1"></i>Export</a>
			</div>
		</form>
	</div>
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
							<td>{{ optional($appointment->appointment_time)->format('Y-m-d H:i') }}</td>
							<td class="text-uppercase">{{ $appointment->status }}</td>
						</tr>
					@empty
						<tr>
							<td colspan="6" class="text-center py-4">No data found.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
</div>
@endsection

