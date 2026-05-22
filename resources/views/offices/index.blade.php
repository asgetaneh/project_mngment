@extends('layouts.app')

@section('title', 'Offices')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Offices</h4>
            <small class="text-muted">Parent / child structure</small>
        </div>
        <a href="{{ route('offices.create') }}" class="btn btn-primary btn-sm">Add Office</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($offices->isEmpty())
                <div class="text-muted">No offices yet.</div>
            @else
                <ul class="list-unstyled">
                    @foreach($offices as $office)
                        @include('offices._office_node', ['office' => $office, 'level' => 0])
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
