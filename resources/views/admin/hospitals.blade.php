@extends('layouts.admin')

@section('title', 'Hospitals - Admin')

@section('content')
<style>
	/* Scoped styles for Hospitals page */
	.page-title h3 { font-weight: 700; }
	.section-card { border-radius: 14px; border: 1px solid rgba(0,0,0,.06); box-shadow: 0 10px 24px rgba(0,0,0,.08); }
	.table thead th { background: #f8fafc; color: #334155; border-bottom: 1px solid rgba(0,0,0,.06); }
	.table tbody tr:hover { background-color: rgba(148,163,184,.08); }
	.table-striped>tbody>tr:nth-of-type(odd)>* { --bs-table-accent-bg: rgba(0,0,0,.015); }
</style>
<div class="d-flex justify-content-between align-items-center mb-3 page-title">
	<h3 class="mb-0"><i class="fas fa-hospital me-2"></i>Hospitals</h3>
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
						<th>Location</th>
						<th>Approved</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
					@forelse($hospitals as $index => $hospital)
						<tr>
							<td>{{ $index + 1 }}</td>
							<td>{{ $hospital->name }}</td>
							<td>{{ $hospital->email }}</td>
							<td>{{ $hospital->phone }}</td>
							<td>{{ $hospital->location }}</td>
							<td>
								<span class="badge {{ $hospital->is_approved ? 'bg-success' : 'bg-warning' }}">
									{{ $hospital->is_approved ? 'Approved' : 'Pending' }}
								</span>
							</td>
							<td>
								@if(!$hospital->is_approved)
									<form method="POST" action="{{ route('admin.hospitals.approve', $hospital) }}" class="d-inline">
										@csrf
										<button class="btn btn-sm btn-success">Approve</button>
									</form>
									<form method="POST" action="{{ route('admin.hospitals.reject', $hospital) }}" class="d-inline">
										@csrf
										<button class="btn btn-sm btn-danger">Reject</button>
									</form>
								@endif
							</td>
						</tr>
					@empty
						<tr>
							<td colspan="7" class="text-center py-4">No hospitals found.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
</div>
@endsection

