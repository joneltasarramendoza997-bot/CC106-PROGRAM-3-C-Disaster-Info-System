@extends('admin.layout')

@section('title', 'Overview')

@section('content')
    <header class="admin-hero">
        <p>Barangay Buenavista, Bato</p>
        <h1>Manage website content</h1>
    </header>

    <section class="admin-overview" aria-labelledby="content-sections">
        <h2 id="content-sections">Content sections</h2>

        <ul class="admin-section-grid" role="list">
            @foreach ($sections as $key => $section)
                <li>
                    <a class="admin-section-card admin-section-card--{{ $key }}" href="{{ route('admin.'.$key.'.index') }}">
                        <div class="admin-section-heading">
                            <h3>{{ $section['label'] }}</h3>
                            <span aria-hidden="true">&rarr;</span>
                        </div>
                        <p>{{ $section['description'] }}</p>

                        <dl class="admin-section-stats">
                            <div>
                                <dt>Records</dt>
                                <dd>{{ $section['counts']->total }}</dd>
                            </div>
                            <div>
                                <dt>Published</dt>
                                <dd>{{ $section['counts']->published }}</dd>
                            </div>
                        </dl>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endsection
