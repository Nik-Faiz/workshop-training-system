@extends('layouts.app')

@section('title', 'Create Workshop')

@section('content')
<div class="page-wrapper">
    <div class="page-container">
        <div class="page-header">
            <h1><i class="fas fa-plus-circle"></i> Create New Workshop</h1>
            <a href="{{ route('workshops.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('workshops.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Workshop Code <span class="text-muted">*</span></label>
                            <input type="text" name="workshop_code" class="form-control" placeholder="e.g., WS001" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title <span class="text-muted">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="Workshop title" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description <span class="text-muted">*</span></label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Workshop description" required></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Start Date <span class="text-muted">*</span></label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">End Date <span class="text-muted">*</span></label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Venue <span class="text-muted">*</span></label>
                            <input type="text" name="venue" class="form-control" placeholder="Location" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Capacity <span class="text-muted">*</span></label>
                            <input type="number" name="capacity" class="form-control" placeholder="Max participants" required min="1">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="pending">Pending</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Workshop
                        </button>
                        <a href="{{ route('workshops.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection