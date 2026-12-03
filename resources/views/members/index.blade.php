@extends('layouts.app')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">
        Members <span class="badge bg-secondary fs-6 align-middle">{{ $totalMembers }}</span>
    </h3>
    <a href="{{ route('members.create') }}" class="btn btn-rupp">
        <i class="bi bi-person-plus me-1"></i> New member
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <!-- Search by Name or Member Code -->
        <form method="GET" action="{{ route('members.index') }}" class="row g-2 mb-3">
            <div class="col-md-9">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Search by name or member code">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-rupp flex-grow-1">Search</button>
                <a href="{{ route('members.index') }}" class="btn btn-outline-secondary flex-grow-1">Reset</a>
            </div>
        </form>

        <!-- Members Table -->
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td class="text-muted">{{ $member->code }}</td>
                            <td class="fw-semibold">{{ $member->name }}</td>
                            <!-- Fallback to "-" when optional email or phone is null -->
                            <td>{{ $member->email ?? '-' }}</td>
                            <td>{{ $member->phone ?? '-' }}</td>
                            <!-- Format date as "15 Sep 2026" -->
                            <td>{{ $member->joined_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No members found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
