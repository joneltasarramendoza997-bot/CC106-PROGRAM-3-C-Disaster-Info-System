@extends('layouts.app')

@section('title', 'Emergency contacts')

@section('content')
    <section class="panel">
        <h1>Emergency contacts</h1>
        <div class="card-list">
            @forelse ($contacts as $contact)
                <article class="card">
                    <h2>{{ $contact->name }}</h2>

                    @if ($contact->telephone)
                        <p><strong>Telephone</strong> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact->telephone) }}">{{ $contact->telephone }}</a></p>
                    @endif

                    @if ($contact->mobile)
                        <p><strong>Mobile</strong> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact->mobile) }}">{{ $contact->mobile }}</a></p>
                    @endif

                    @if (! $contact->telephone && ! $contact->mobile)
                        <p class="muted">No phone number listed.</p>
                    @endif
                </article>
            @empty
                <p class="empty">No contacts have been posted yet.</p>
            @endforelse
        </div>
        <p class="muted">Sources <a href="https://batocatanduanes.gov.ph/contact-us/emergency-hotlines/">Bato emergency hotlines</a> and <a href="https://batocatanduanes.gov.ph/contact-us/feedback-hotlines/">Bato feedback hotlines</a>.</p>
    </section>
@endsection
