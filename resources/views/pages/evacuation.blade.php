@extends('layouts.app')

@section('title', 'Evacuation centers')

@section('content')
    <section class="panel">
        <h1>Evacuation centers</h1>
        <p>Confirm which centers are open and which routes to use with <a href="{{ route('contacts') }}">Bato MDRRMO</a> or your barangay officials.</p>
        <div class="card-list">
            @forelse ($centers as $center)
                <article class="card">
                    <h2>{{ $center->name }}</h2>
                    <p><strong>Location</strong> {{ $center->address }}</p>

                    @if ($center->landmark)
                        <p><strong>Landmark</strong> {{ $center->landmark }}</p>
                    @endif

                    @if ($center->capacity)
                        <p><strong>Estimated capacity</strong> {{ number_format($center->capacity) }} households</p>
                    @endif
                </article>
            @empty
                <p class="empty">No evacuation centers have been posted yet.</p>
            @endforelse
        </div>
        <p class="muted">Sources <a href="https://r5.emb.gov.ph/notice-of-public-hearing-consultation/">EMB Region V</a> and <a href="https://region5.dilg.gov.ph/bicol-dagyaw-town-hall-meeting-2026-project-t-i-b-a-y-tahanang-inklusibo-at-batayang-ayos-para-sa-yaman-ng-pamilya/">DILG Region V</a>.</p>
    </section>
@endsection
