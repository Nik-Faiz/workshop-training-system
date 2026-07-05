@extends('layouts.app')

@section('title', 'Workshops')

@section('content')
<div class="page-wrapper">
    <div class="page-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1>Workshops</h1>
            <a href="{{ route('workshops.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> New Workshop
            </a>
        </div>

        <!-- Search and Filter -->
        <div class="search-box">
            <form method="GET" action="{{ route('workshops.index') }}">
                <div class="search-row">
                    <div class="search-field">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by title, code, or venue..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="search-field">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                    <div class="search-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <a href="{{ route('workshops.index') }}" class="btn btn-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Workshops Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Title</th>
                                <th>Venue</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Capacity</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($workshops as $workshop)
                                <tr>
                                    <td><strong>{{ $workshop->workshop_code }}</strong></td>
                                    <td>{{ $workshop->title }}</td>
                                    <td>{{ $workshop->venue }}</td>
                                    <td>{{ date('d M Y', strtotime($workshop->start_date)) }}</td>
                                    <td>{{ date('d M Y', strtotime($workshop->end_date)) }}</td>
                                    <td>{{ $workshop->capacity }}</td>
                                    <td>
                                        <span class="badge badge-{{ $workshop->status }}">
                                            {{ ucfirst($workshop->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('workshops.edit', $workshop) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('workshops.destroy', $workshop) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this workshop?')">Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <p style="padding: 30px 0; color: #94a3b8;">
                                            <i class="fas fa-inbox" style="font-size: 24px; display: block; margin-bottom: 10px;"></i>
                                            No workshops found.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(isset($workshops) && $workshops->hasPages())
                    <div class="pagination-wrapper">
                        {{ $workshops->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection