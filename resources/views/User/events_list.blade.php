{{-- USER --}}

@extends('layout')

@section('title', 'Event List')

@section('content')
    <div class="container mt-3">

        <div class="event-list-title mb-4">
            <h1>Event List</h1>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif

        <div class="row mb-5 filter-form">
            <form action="{{ route('events.index') }}" method="GET" class="w-100">
                <div class="row">

                    {{-- Category Filter --}}
                    <div class="col-md-4 mb-3 mb-md-0">
                        <select name="category" class="form-control">
                            <option value="all">All Categories</option>
                            <option value="teamSports"         {{ request('category') == 'teamSports'         ? 'selected' : '' }}>Team Sports</option>
                            <option value="individualSports"   {{ request('category') == 'individualSports'   ? 'selected' : '' }}>Individual Sports</option>
                            <option value="racquetSports"      {{ request('category') == 'racquetSports'      ? 'selected' : '' }}>Racquet Sports</option>
                            <option value="waterSports"        {{ request('category') == 'waterSports'        ? 'selected' : '' }}>Water Sports</option>
                            <option value="outdoorAdventure"   {{ request('category') == 'outdoorAdventure'   ? 'selected' : '' }}>Outdoor & Adventure</option>
                            <option value="fitnessHealth"      {{ request('category') == 'fitnessHealth'      ? 'selected' : '' }}>Fitness & Health</option>
                        </select>
                    </div>

                    {{-- Starting Time Filter --}}
                    <div class="col-md-4 mb-3 mb-md-0">
                        <select name="starting_time" class="form-control">
                            <option value="">All Time</option>
                            <option value="3" {{ request('starting_time') == '3' ? 'selected' : '' }}>Starting in 3 Days</option>
                            <option value="7" {{ request('starting_time') == '7' ? 'selected' : '' }}>Starting in 7 Days</option>
                        </select>
                    </div>

                    {{-- State Filter --}}
                    <div class="col-md-3 mb-3 mb-md-0">
                        <select name="state" class="form-control">
                            <option value="all">All States</option>
                            @foreach ($states as $state)
                                <option value="{{ $state }}" {{ request('state') == $state ? 'selected' : '' }}>{{ $state }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>

                </div>
            </form>
        </div>

        @if(isset($noEvents) && $noEvents)
            <div class="alert alert-info">No events found.</div>
        @else
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Published by</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($events as $event)
                            <tr>
                                <td>{{ $event->id }}</td>
                                <td>{{ $event->name }}</td>
                                <td>{{ $categoryLabels[$event->category] ?? $event->category }}</td>
                                <td>{{ $event->status }}</td>
                                <td>
                                    @if($event->organizer_id === null)
                                        Admin
                                    @elseif($event->organizer)
                                        {{ $event->organizer->user->name }}
                                    @else
                                        Unknown
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-info btn-sm more-details-btn">
                                            <i class="fas fa-info-circle"></i> Details
                                        </a>

                                        @if(auth()->user()->favoriteEvents->contains($event->id))
                                            <form action="{{ route('events.unfavorite', $event->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-heart"></i> Unfavorite
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('events.favorite', $event->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="far fa-heart"></i> Favorite
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="alert alert-info mb-0">No events found matching your filters.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

    </div>
@endsection
