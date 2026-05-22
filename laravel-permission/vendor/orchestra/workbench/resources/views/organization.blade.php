@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="h3">Organization</h1>

    @if($section === 'overview')
        <p class="text-muted">Explore Teams, Roles, and Departments within the ICT Directorate.</p>
    @elseif($section === 'teams')
        <h4>Teams</h4>
        <p class="text-muted">List of all teams goes here.</p>
        
    @elseif($section === 'roles')
        <h4>Roles</h4>
        <p class="text-muted">Manage user roles and permissions here.</p>
    @elseif($section === 'departments')
        <h4>Departments</h4>
        <p class="text-muted">Organize departments and responsibilities here.</p>
    @endif
</div>
@endsection
