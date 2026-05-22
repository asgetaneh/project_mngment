@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        @if (View::exists('components.partials.sidebar'))
            <div class="col-md-2 d-none d-md-block">
                @include('components.partials.sidebar')
            </div>
            <div class="col-md-10">
        @else
            <div class="col-12">
        @endif

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Dashboard</h1>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Overview</h5>
                            <p class="card-text text-muted">Quick stats</p>
                            <span class="badge bg-primary fs-6">{{ $activeProjects ?? 0 }} Active</span>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Announcements</h5>
                            <p class="card-text text-muted">Latest updates</p>
                            <span class="badge bg-success fs-6">{{ $newAnnouncements ?? 0 }} New</span>
                        </div>
                    </div>
                </div>

                <div class="col-sm-12 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Upcoming Phases</h5>
                            <p class="card-text text-muted">Milestones and deadlines</p>
                            <span class="badge bg-warning text-dark fs-6">
                                {{ ($upcomingPhases ?? 0) > 0 ? ($upcomingPhases . ' Upcoming') : 'No upcoming phases' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
