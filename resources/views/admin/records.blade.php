@extends('admin.layout')

@section('title', 'Manage '.$title)

@section('content')
    <header class="admin-page-heading">
        <div>
            <h1>{{ $title }}</h1>
            <p>{{ config('admin.sections.'.$section.'.description') }}</p>
        </div>
        <a class="button" href="{{ route('admin.'.$section.'.create') }}">Add {{ $label }}</a>
    </header>

    @if ($records->isEmpty())
        <div class="admin-surface admin-empty">
            <h2>No entries on this page</h2>
            @if ($records->total() === 0)
                <p>Use <strong>Add {{ $label }}</strong> to create the first entry.</p>
            @else
                <a href="{{ $records->url(1) }}">Return to page 1</a>
            @endif
        </div>
    @else
        <section class="admin-surface" aria-label="{{ $title }} records">
            <div class="admin-record-head admin-record-grid" aria-hidden="true">
                <span>Record</span>
                <span>Visibility</span>
                <span>Last updated</span>
                <span>Actions</span>
            </div>

            <ul class="admin-record-list" role="list">
                @foreach ($records as $record)
                    @php
                        $name = $record->{$nameField};
                        $detail = match ($section) {
                            'guides' => $record->category,
                            'contacts' => implode(' · ', array_filter([$record->telephone, $record->mobile])),
                            'evacuation-centers' => $record->address,
                            'announcements' => $record->posted_by,
                        };
                    @endphp

                    <li class="admin-record-grid admin-record">
                        <div class="admin-record-name">
                            <h2>{{ $name }}</h2>
                            @if ($detail)
                                <p>{{ $detail }}</p>
                            @endif
                        </div>

                        <span class="admin-status {{ $record->is_published ? 'admin-status--published' : 'admin-status--hidden' }}">
                            {{ $record->is_published ? 'Published' : 'Hidden' }}
                        </span>

                        <div class="admin-record-date">
                            @if ($record->updated_at)
                                <span class="admin-sr-only">Last updated </span>
                                <time datetime="{{ $record->updated_at->toDateString() }}">{{ $record->updated_at->format('M j, Y') }}</time>
                            @else
                                <span aria-label="Update date unavailable">&mdash;</span>
                            @endif
                        </div>

                        <div class="admin-record-actions">
                            <a class="button button-secondary" href="{{ route('admin.'.$section.'.edit', $record) }}"
                                aria-label="Edit {{ $name }}">Edit</a>
                            <form method="post" action="{{ route('admin.'.$section.'.destroy', $record) }}"
                                onsubmit="return confirm('Delete this record? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button class="button button-danger" type="submit" aria-label="Delete {{ $name }}">Delete</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="admin-list-footer">
                <p>Showing {{ $records->firstItem() }}&ndash;{{ $records->lastItem() }} of {{ $records->total() }}</p>

                @if ($records->hasPages())
                    <nav class="admin-pagination" aria-label="Record pages">
                        @if ($records->previousPageUrl())
                            <a href="{{ $records->previousPageUrl() }}">Previous</a>
                        @endif
                        <span>Page {{ $records->currentPage() }} of {{ $records->lastPage() }}</span>
                        @if ($records->nextPageUrl())
                            <a href="{{ $records->nextPageUrl() }}">Next</a>
                        @endif
                    </nav>
                @endif
            </div>
        </section>
    @endif
@endsection
