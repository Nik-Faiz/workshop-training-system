@extends('layouts.app')

@section('title', 'Edit Registration')

@section('content')
<div class="page-wrapper">
    <div class="page-container">
        <div class="page-header">
            <h1><i class="fas fa-edit"></i> Edit Registration</h1>
            <a href="{{ route('registrations.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('registrations.update', $registration) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Workshop <span class="text-muted">*</span></label>
                            <select name="workshop_id" class="form-select" required>
                                <option value="">Select Workshop</option>
                                @foreach($workshops ?? [] as $workshop)
                                    <option value="{{ $workshop->id }}" {{ $registration->workshop_id == $workshop->id ? 'selected' : '' }}>
                                        {{ $workshop->title }} ({{ $workshop->workshop_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Participant <span class="text-muted">*</span></label>
                            <select name="participant_id" class="form-select" required>
                                <option value="">Select Participant</option>
                                @foreach($participants ?? [] as $participant)
                                    <option value="{{ $participant->id }}" {{ $registration->participant_id == $participant->id ? 'selected' : '' }}>
                                        {{ $participant->first_name }} {{ $participant->last_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Registration Date <span class="text-muted">*</span></label>
                            <input type="date" name="registration_date" class="form-control" value="{{ $registration->registration_date->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fee (RM) <span class="text-muted">*</span></label>
                            <input type="number" step="0.01" name="fee" class="form-control" value="{{ $registration->fee }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Payment Status <span class="text-muted">*</span></label>
                            <select name="payment_status" class="form-select" required>
                                <option value="pending" {{ $registration->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $registration->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="cancelled" {{ $registration->payment_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Registration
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