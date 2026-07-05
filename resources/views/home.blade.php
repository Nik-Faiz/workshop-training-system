@extends('layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="page-container">
        <div class="card">
            <div class="card-header">
                <h5>Dashboard</h5>
            </div>
            <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif
                <p>You are logged in!</p>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-right"></i> Go to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection