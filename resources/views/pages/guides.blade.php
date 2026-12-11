@extends('layouts.app')

@section('title', 'Preparedness guides')

@push('scripts')
    <script src="{{ asset('checklist.js') }}" defer></script>
@endpush

@section('content')
    <section class="panel">
        <h1>Preparedness guides and checklists</h1>

        @forelse ($guideGroups as $category => $guides)
            <section class="guide-group">
                <h2>{{ $category }}</h2>
                <div class="card-list">
                    @foreach ($guides as $guide)
                        <article class="card">
                            <h3>{{ $guide->title }}</h3>
                            <p class="multiline">{{ $guide->content }}</p>

                            @php($items = $guide->checklistItems())
                            @if ($items)
                                <fieldset class="checklist">
                                    <legend>Checklist</legend>
                                    @foreach ($items as $index => $item)
                                        <label class="checkbox-row">
                                            <input type="checkbox" data-checklist-key="buenavista-guide-{{ $guide->id }}-{{ $guide->updated_at->timestamp }}-{{ $index }}">
                                            <span>{{ $item }}</span>
                                        </label>
                                    @endforeach
                                </fieldset>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @empty
            <p class="empty">No guides have been posted yet.</p>
        @endforelse
    </section>
@endsection
