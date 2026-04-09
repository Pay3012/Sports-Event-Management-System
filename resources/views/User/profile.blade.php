{{-- USER --}}

@extends('layout')

@section('title', 'My Profile')

@section('content')
<div class="container mt-3">

    <div class="profile-header mb-4">
        <h1>My Profile</h1>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Profile Info --}}
    <div class="card mb-4">
        <div class="card-header">Profile Information</div>
        <div class="card-body d-flex justify-content-between align-items-center">
            <div class="user-info">
                <h4 class="user-name">{{ $user->name }}</h4>
                <p class="user-email mb-0">{{ $user->email }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('profile.edit') }}" class="btn btn-edit-profile">Edit Profile</a>
                @if(!$user->is_organizer)
                    <a href="{{ route('organizer.request.form') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-user-tie"></i> Become an Organizer
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Stats Dashboard --}}
    <h3>My Activity</h3>
    <div class="admin-metrics mt-3">

        {{-- Upcoming Sessions --}}
        <div class="metrics-card">
            <a href="{{ route('profile.upcoming_events') }}" class="metrics-card-link">
                <i class="fas fa-calendar-check metrics-icon"></i>
                <div class="metrics-info">
                    <strong>{{ $upcomingSessionsCount }}</strong>
                    Upcoming Sessions
                </div>
            </a>
        </div>

        {{-- Events Attended --}}
        <div class="metrics-card">
            <a href="{{ route('profile.registered_events') }}" class="metrics-card-link">
                <i class="fas fa-ticket-alt metrics-icon"></i>
                <div class="metrics-info">
                    <strong>{{ $eventsAttended }}</strong>
                    Events Attended
                </div>
            </a>
        </div>

        {{-- Order History --}}
        <div class="metrics-card">
            <a href="{{ route('profile.orders') }}" class="metrics-card-link">
                <i class="fas fa-receipt metrics-icon"></i>
                <div class="metrics-info">
                    <strong>{{ $orderHistoryCount }}</strong>
                    Orders
                </div>
            </a>
        </div>

        {{-- Favorited Events --}}
        <div class="metrics-card">
            <a href="{{ route('profile.favorites') }}" class="metrics-card-link">
                <i class="fas fa-heart metrics-icon"></i>
                <div class="metrics-info">
                    <strong>{{ $favoritedEventsCount }}</strong>
                    Favorite Events
                </div>
            </a>
        </div>

        {{-- Votes Made --}}
        <div class="metrics-card">
            <a href="{{ route('profile.votes') }}" class="metrics-card-link">
                <i class="fas fa-vote-yea metrics-icon"></i>
                <div class="metrics-info">
                    <strong>{{ $totalVotesMade }}</strong>
                    Votes Cast
                </div>
            </a>
        </div>

        {{-- Reviews Written --}}
        <div class="metrics-card">
            <a href="{{ route('profile.reviews') }}" class="metrics-card-link">
                <i class="fas fa-star metrics-icon"></i>
                <div class="metrics-info">
                    <strong>{{ $reviewHistoryCount }}</strong>
                    Reviews Written
                </div>
            </a>
        </div>

    </div>

</div>
@endsection
