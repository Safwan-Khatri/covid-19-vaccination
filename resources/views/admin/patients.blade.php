@extends('layouts.admin')

@section('title', 'Patients - Admin')

@section('content')
<style>
	/* Scoped styles for Patients page */
	.page-title h3 { font-weight: 700; }
	.section-card { border-radius: 14px; border: 1px solid rgba(0,0,0,.06); box-shadow: 0 10px 24px rgba(0,0,0,.08); }
	.table thead th { background: #f8fafc; color: #334155; border-bottom: 1px solid rgba(0,0,0,.06); }
	.table tbody tr:hover { background-color: rgba(148,163,184,.08); }
	.table-striped>tbody>tr:nth-of-type(odd)>* { --bs-table-accent-bg: rgba(0,0,0,.015); }
</style>
<div class="d-flex justify-content-between align-items-center mb-3 page-title">
	<h3 class="mb-0"><i class="fas fa-users me-2"></i>Patients</h3>
</div>

<div class="card section-card">
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-striped table-hover align-middle mb-0">
				<thead>
					<tr>
						<th>#</th>
						<th>Name</th>
						<th>Email</th>
						<th>Phone</th>
						<th>Address</th>
						<th>Registered</th>
					</tr>
				</thead>
				<tbody>
					@forelse($patients as $index => $patient)
						<tr>
							<td>{{ $index + 1 }}</td>
							<td>{{ $patient->name }}</td>
							<td>{{ $patient->email }}</td>
							<td>{{ $patient->phone }}</td>
							<td>{{ $patient->address }}</td>
							<td>{{ optional($patient->created_at)->format('Y-m-d') }}</td>
						</tr>
					@empty
						<tr>
							<td colspan="6" class="text-center py-4">No patients found.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
</div>
@endsection

