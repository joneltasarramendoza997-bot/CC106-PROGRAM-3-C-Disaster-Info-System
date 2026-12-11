@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="panel">
        <h1>Disaster preparedness in Buenavista</h1>
        <p>Find emergency contacts, check where to evacuate, and prepare your household.</p>

        <div class="actions home-actions">
            <a class="button" href="{{ route('contacts') }}">Find emergency contacts</a>
            <a class="button button-secondary" href="{{ route('evacuation') }}">Find evacuation centers</a>
        </div>

        @if ($latestAnnouncement)
            <section class="card announcement-highlight">
                <h2>Latest announcement</h2>
                <h3>{{ $latestAnnouncement->title }}</h3>
                @include('pages.announcement-details', ['announcement' => $latestAnnouncement])
                <a href="{{ route('announcements') }}">View all announcements</a>
            </section>
        @endif
    </section>
@endsection
