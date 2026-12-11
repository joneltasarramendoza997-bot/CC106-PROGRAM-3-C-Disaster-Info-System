@extends('layouts.app')

@section('title', 'Announcements')

@section('content')
    <section class="panel">
        <h1>Community announcements</h1>
        <div class="card-list">
            @forelse ($announcements as $announcement)
                <article class="card">
                    <h2>{{ $announcement->title }}</h2>
                    @include('pages.announcement-details')
                </article>
            @empty
                <p class="empty">No announcements have been posted yet.</p>
            @endforelse
        </div>
    </section>
@endsection
