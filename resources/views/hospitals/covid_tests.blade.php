@extends('layouts.app')

@section('title', 'Hospital COVID Tests')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0"><i class="fas fa-vials me-2"></i>COVID Tests</h4>
            </div>
            <div class="card-body">
                @if(isset($tests) && $tests->count())
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Result</th>
                                <th>Notes</th>
                                <th>Updated At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tests as $test)
                            <tr>
                                <td>{{ $test->id }}</td>
                                <td>{{ optional($test->patient)->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $test->result === 'positive' ? 'danger' : ($test->result === 'negative' ? 'success' : 'secondary') }}">
                                        {{ ucfirst($test->result) }}
                                    </span>
                                </td>
                                <td>{{ $test->notes }}</td>
                                <td>{{ $test->updated_at?->format('Y-m-d H:i') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('hospital.covid.tests.update', $test) }}" class="row g-2">
                                        @csrf
                                        <div class="col-auto">
                                            <select name="result" class="form-select form-select-sm" required>
                                                <option value="pending" {{ $test->result === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="positive" {{ $test->result === 'positive' ? 'selected' : '' }}>Positive</option>
                                                <option value="negative" {{ $test->result === 'negative' ? 'selected' : '' }}>Negative</option>
                                            </select>
                                        </div>
                                        <div class="col-auto">
                                            <input type="text" name="notes" class="form-control form-control-sm" placeholder="Notes" value="{{ old('notes', $test->notes) }}">
                                        </div>
                                        <div class="col-auto">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Update</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="mb-0">No COVID test records found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection


