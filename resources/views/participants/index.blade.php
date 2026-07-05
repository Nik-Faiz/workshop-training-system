@extends('layouts.app')

@section('title', 'Participants')

@section('content')
<div class="page-wrapper">
    <div class="page-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1>Participants</h1>
            <a href="{{ route('participants.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> New Participant
            </a>
        </div>

        <!-- Search -->
        <div class="search-box">
            <form method="GET" action="{{ route('participants.index') }}">
                <div class="search-row">
                    <div class="search-field">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by name, ID, or email..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="search-field">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="search-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <a href="{{ route('participants.index') }}" class="btn btn-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Participants Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Organization</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($participants as $participant)
                                <tr>
                                    <td><strong>{{ $participant->participant_id }}</strong></td>
                                    <td>{{ $participant->first_name }} {{ $participant->last_name }}</td>
                                    <td>{{ $participant->email }}</td>
                                    <td>{{ $participant->phone ?? '-' }}</td>
                                    <td>{{ $participant->organization ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $participant->status }}">
                                            {{ ucfirst($participant->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('participants.edit', $participant) }}" class="btn btn-sm btn-warning"> edit </a>
                                            <form action="{{ route('participants.destroy', $participant) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <p style="padding: 30px 0; color: #94a3b8;">
                                            <i class="fas fa-inbox" style="font-size: 24px; display: block; margin-bottom: 10px;"></i>
                                            No participants found.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(isset($participants) && $participants->hasPages())
                    <div class="pagination-wrapper">
                        {{ $participants->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection