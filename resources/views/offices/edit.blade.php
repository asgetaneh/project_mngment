@extends('layouts.app')

@section('title', 'Edit Office')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Edit Office</h4>
        <a href="{{ route('offices.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>

    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                </div>
            @endif

            <form action="{{ route('offices.update', $office) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="parent_id" class="form-label">Parent Office</label>
                    <select name="parent_id" id="parent_id" class="form-select">
                        <option value="">— None (top level) —</option>
                        @foreach($parents as $p)
                            <option value="{{ $p->id }}" {{ old('parent_id', $office->parent_id) == $p->id ? 'selected' : '' }}>
                                {{ $p->name }} {{ $p->code ? "({$p->code})" : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Office Name</label>
                    <input id="name" name="name" class="form-control" value="{{ old('name', $office->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="code" class="form-label">Code</label>
                    <input id="code" name="code" class="form-control" value="{{ old('code', $office->code) }}">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $office->description) }}</textarea>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" value="1" id="is_active" name="is_active" {{ old('is_active', $office->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>

                <div class="mb-3">
                    <label for="sort_order" class="form-label">Sort Order</label>
                    <input id="sort_order" name="sort_order" type="number" class="form-control" value="{{ old('sort_order', $office->sort_order) }}">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('offices.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
