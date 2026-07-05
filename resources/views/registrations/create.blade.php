@extends('layouts.app')

@section('title', 'Create Registration')

@section('content')
<div class="page-wrapper">
    <div class="page-container">
        <div class="page-header">
            <h1><i class="fas fa-plus-circle"></i> Create New Registration</h1>
            <a href="{{ route('registrations.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('registrations.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Workshop <span class="text-muted">*</span></label>
                            <select name="workshop_id" class="form-select" required>
                                <option value="">Select Workshop</option>
                                @foreach($workshops ?? [] as $workshop)
                                    <option value="{{ $workshop->id }}">{{ $workshop->title }} ({{ $workshop->workshop_code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Participant <span class="text-muted">*</span></label>
                            <select name="participant_id" class="form-select" required>
                                <option value="">Select Participant</option>
                                @foreach($participants ?? [] as $participant)
                                    <option value="{{ $participant->id }}">{{ $participant->first_name }} {{ $participant->last_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Registration Date <span class="text-muted">*</span></label>
                            <input type="date" name="registration_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fee (RM) <span class="text-muted">*</span></label>
                            <input type="number" step="0.01" name="fee" class="form-control" value="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Payment Status <span class="text-muted">*</span></label>
                            <select name="payment_status" class="form-select" required>
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Registration
                        </button>
                        <a href="{{ route('registrations.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection