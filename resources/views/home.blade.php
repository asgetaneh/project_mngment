@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item active">Overview</li>
@endsection

@section('content')
<div class="text-center mt-4">
    <h1 class="fw-bold text-primary">📊 ICT Project Overview</h1>
    <p class="lead text-muted">Quick stats and insights about ongoing ICT projects</p>
</div>

<!-- 🔷 Info Cards -->
<div class="row mt-5 text-center">

    <!-- 📊 Overview -->
    <div class="col-md-4 mb-3">
        <a href="{{ route('overview') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h4 class="text-primary">📊 Overview</h4>
                    <p class="text-muted">
                        Quick stats and insights about ongoing ICT projects.
                    </p>
                    <p class="fw-bold display-6">12 Active</p>
                </div>
            </div>
        </a>
    </div>

    <!-- 📢 Announcements -->
    <div class="col-md-4 mb-3">
        <a href="{{ route('announcements') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h4 class="text-primary">📢 Announcements</h4>
                    <p class="text-muted">
                        Latest updates from the ICT Development Directorate.
                    </p>
                    <p class="fw-bold">3 New Updates</p>
                </div>
            </div>
        </a>
    </div>

    <!-- 📅 Upcoming Phases -->
    <div class="col-md-4 mb-3">
        <a href="{{ route('phases.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h4 class="text-primary">📅 Upcoming Phases</h4>
                    <p class="text-muted">
                        Track project milestones and deadlines easily.
                    </p>
                    <p class="fw-bold">Next: May 15</p>
                </div>
            </div>
        </a>
    </div>

</div>



@endsection
