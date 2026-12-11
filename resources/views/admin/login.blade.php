@extends('admin.layout')

@section('title', 'Admin sign in')

@section('content')
    <div class="admin-auth-card admin-surface">
        <header class="admin-auth-brand">
            <span class="admin-mark" aria-hidden="true">B</span>
            <div>
                <p>Bato, Catanduanes</p>
                <strong>Buenavista Disaster Info System</strong>
            </div>
            <a href="{{ route('home') }}"><span aria-hidden="true">&larr;</span> Public website</a>
        </header>

        <section class="admin-auth-form" aria-labelledby="sign-in-heading">
            <h1 id="sign-in-heading">Admin sign in</h1>
            @include('admin.errors')

            <form class="admin-fields" method="post" action="{{ route('login') }}">
                @csrf
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>

                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>

                <button class="button" type="submit">Sign in</button>
            </form>
        </section>
    </div>
@endsection
