@extends('layouts.app')

@section('title', 'Edit Participant')

@section('content')
<div class="page-wrapper">
    <div class="page-container">
        <div class="page-header">
            <h1><i class="fas fa-edit"></i> Edit Participant</h1>
            <a href="{{ route('participants.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('participants.update', $participant) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Participant ID <span class="text-muted">*</span></label>
                            <input type="text" name="participant_id" class="form-control" value="{{ $participant->participant_id }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-muted">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ $participant->email }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name <span class="text-muted">*</span></label>
                            <input type="text" name="first_name" class="form-control" value="{{ $participant->first_name }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name <span class="text-muted">*</span></label>
                            <input type="text" name="last_name" class="form-control" value="{{ $participant->last_name }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ $participant->phone }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Organization</label>
                            <input type="text" name="organization" class="form-control" value="{{ $participant->organization }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ $participant->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $participant->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Participant
                        </button>
                        <a href="{{ route('participants.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection