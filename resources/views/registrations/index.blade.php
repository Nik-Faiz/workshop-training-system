@extends('layouts.app')

@section('title', 'Registrations')

@section('content')
<div class="page-wrapper">
    <div class="page-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1>Registrations</h1>
            <a href="{{ route('registrations.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> New Registration
            </a>
        </div>

        <!-- Filter -->
        <div class="search-box">
            <form method="GET" action="{{ route('registrations.index') }}">
                <div class="search-row">
                    <div class="search-field">
                        <select name="workshop_id" class="form-select">
                            <option value="">All Workshops</option>
                            @foreach($workshops as $workshop)
                                <option value="{{ $workshop->id }}" {{ request('workshop_id') == $workshop->id ? 'selected' : '' }}>
                                    {{ $workshop->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="search-field">
                        <select name="payment_status" class="form-select">
                            <option value="">All Payment Status</option>
                            <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="cancelled" {{ request('payment_status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="search-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('registrations.index') }}" class="btn btn-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Registrations Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Workshop</th>
                                <th>Participant</th>
                                <th>Registration Date</th>
                                <th>Fee (RM)</th>
                                <th>Payment Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($registrations as $registration)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $registration->workshop->title }}</td>
                                    <td>{{ $registration->participant->full_name }}</td>
                                    <td>{{ date('d M Y', strtotime($registration->registration_date)) }}</td>
                                    <td>RM {{ number_format($registration->fee, 2) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $registration->payment_status }}">
                                            {{ ucfirst($registration->payment_status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('registrations.edit', $registration) }}" class="btn btn-sm btn-warning"> edit </a>
                                            <form action="{{ route('registrations.destroy', $registration) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"> delete </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <p style="padding: 30px 0; color: #94a3b8;">
                                            <i class="fas fa-inbox" style="font-size: 24px; display: block; margin-bottom: 10px;"></i>
                                            No registrations found.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(isset($registrations) && $registrations->hasPages())
                    <div class="pagination-wrapper">
                        {{ $registrations->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection