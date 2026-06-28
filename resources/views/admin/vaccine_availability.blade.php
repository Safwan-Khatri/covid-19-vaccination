@extends('layouts.admin')

@section('title', 'Vaccine Availability - Admin')

@section('content')
<style>
	/* Scoped styles for Vaccine Availability page */
	.page-title h3 { font-weight: 700; }
	.section-card { border-radius: 14px; border: 1px solid rgba(0,0,0,.06); box-shadow: 0 10px 24px rgba(0,0,0,.08); }
	.table thead th { background: #f8fafc; color: #334155; border-bottom: 1px solid rgba(0,0,0,.06); }
	.table tbody tr:hover { background-color: rgba(148,163,184,.08); }
	.table-striped>tbody>tr:nth-of-type(odd)>* { --bs-table-accent-bg: rgba(0,0,0,.015); }
</style>
<div class="d-flex justify-content-between align-items-center mb-3 page-title">
	<h3 class="mb-0"><i class="fas fa-syringe me-2"></i>Vaccine Availability</h3>
</div>

<div class="card section-card">
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-striped table-hover align-middle mb-0">
				<thead>
					<tr>
						<th>#</th>
						<th>Name</th>
						<th>Doses Required</th>
						<th>Available</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					@forelse($vaccines as $index => $vaccine)
						<tr>
							<td>{{ $index + 1 }}</td>
							<td>{{ $vaccine->name }}</td>
							<td>{{ $vaccine->doses_required }}</td>
							<td>
								<span class="badge {{ $vaccine->is_available ? 'bg-success' : 'bg-secondary' }}">{{ $vaccine->is_available ? 'Yes' : 'No' }}</span>
							</td>
							<td>
								<form method="POST" action="{{ route('admin.vaccine.availability.update', $vaccine) }}">
									@csrf
									<select name="is_available" class="form-select form-select-sm d-inline-block w-auto me-2">
										<option value="1" {{ $vaccine->is_available ? 'selected' : '' }}>Available</option>
										<option value="0" {{ !$vaccine->is_available ? 'selected' : '' }}>Unavailable</option>
									</select>
									<button class="btn btn-sm btn-primary">Update</button>
								</form>
							</td>
						</tr>
					@empty
						<tr>
							<td colspan="5" class="text-center py-4">No vaccine data found.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
</div>
@endsection

