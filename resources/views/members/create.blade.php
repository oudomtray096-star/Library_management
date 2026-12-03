@extends('layouts.app')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h4 class="fw-bold mb-0">Add New Member</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('members.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Member Code</label>
                    <input type="text" name="code" value="{{ old('code') }}" class="form-control"
                        placeholder="MEM-0001">

                    @error('code')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control"
                        placeholder="Enter member name">

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                        placeholder="example@email.com">

                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control"
                        placeholder="Enter phone number">

                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-rupp">
                        <i class="bi bi-person-plus"></i> Add Member
                    </button>

                    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>
@endsection
