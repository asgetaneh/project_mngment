@php
    $indent = ($level ?? 0) * 18;
@endphp

<li class="mb-2">
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <div style="width:{{ $indent }}px"></div>

            <div>
                <strong>{{ $office->name }}</strong>
                @if($office->code)
                    <small class="text-muted ms-2">({{ $office->code }})</small>
                @endif

                @if(!$office->is_active)
                    <span class="badge bg-secondary ms-2">inactive</span>
                @endif

                @if($office->description)
                    <div class="text-muted small">{{ $office->description }}</div>
                @endif
            </div>
        </div>

        <div class="btn-group btn-group-sm">
            <a href="{{ route('offices.edit', $office) }}" class="btn btn-outline-secondary">Edit</a>

            <form action="{{ route('offices.destroy', $office) }}" method="POST" onsubmit="return confirm('Delete this office?');" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>

    @if($office->children && $office->children->count())
        <ul class="list-unstyled mt-2 ms-3">
            @foreach($office->children as $child)
                @include('offices._office_node', ['office' => $child, 'level' => ($level ?? 0) + 1])
            @endforeach
        </ul>
    @endif
</li>
