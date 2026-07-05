@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-wrapper">
    <div class="dashboard-container">
        <!-- Dashboard Title -->
        <div class="dashboard-header">
            <h1>Dashboard</h1>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>{{ $totalWorkshops ?? 0 }}</h3>
                <p><i class="fas fa-calendar-alt"></i> Total Workshops</p>
            </div>
            <div class="stat-card">
                <h3>{{ $totalParticipants ?? 0 }}</h3>
                <p><i class="fas fa-users"></i> Total Participants</p>
            </div>
            <div class="stat-card">
                <h3>{{ $totalRegistrations ?? 0 }}</h3>
                <p><i class="fas fa-clipboard-list"></i> Total Registrations</p>
            </div>
            <div class="stat-card">
                <h3>{{ $upcomingWorkshops->count() ?? 0 }}</h3>
                <p><i class="fas fa-clock"></i> Upcoming Workshops</p>
            </div>
        </div>

        <!-- Upcoming Workshops Section -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-calendar-alt"></i> Upcoming Workshops</h5>
            </div>
            <div class="card-body">
                @if(isset($upcomingWorkshops) && $upcomingWorkshops->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Title</th>
                                    <th>Venue</th>
                                    <th>Start Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($upcomingWorkshops as $workshop)
                                    <tr>
                                        <td>{{ $workshop->workshop_code }}</td>
                                        <td>{{ $workshop->title }}</td>
                                        <td>{{ $workshop->venue }}</td>
                                        <td>{{ $workshop->start_date->format('d M Y') }}</td>
                                        <td>
                                            <span class="badge badge-{{ $workshop->status }}">
                                                {{ ucfirst($workshop->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-muted" style="padding: 20px 0;">
                        No upcoming workshops scheduled.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection