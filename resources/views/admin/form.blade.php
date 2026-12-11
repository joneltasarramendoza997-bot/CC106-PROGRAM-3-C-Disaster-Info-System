@extends('admin.layout')

@php
    $editing = $record->exists;
    $heading = ($editing ? 'Edit ' : 'Add ').$label;
    $routePrefix = 'admin.'.$section;
    $action = $editing ? route($routePrefix.'.update', $record) : route($routePrefix.'.store');
    $listUrl = route($routePrefix.'.index');
@endphp

@section('title', $heading)

@section('content')
    <div class="admin-editor">
        <a class="admin-back" href="{{ $listUrl }}"><span aria-hidden="true">&larr;</span> {{ config('admin.sections.'.$section.'.label') }}</a>
        <header class="admin-page-heading">
            <h1>{{ $heading }}</h1>
        </header>

        <form class="admin-surface admin-form" method="post" action="{{ $action }}">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div class="admin-form-content">
                @include('admin.errors')

                <div class="admin-fields">
                    @include('admin.fields.'.$section)
                </div>

                <fieldset class="admin-visibility">
                    <legend>Visibility</legend>
                    <input type="hidden" name="is_published" value="0">
                    <label class="checkbox-row">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $record->is_published))>
                        <span>Show on the public website</span>
                    </label>
                </fieldset>
            </div>

            <div class="admin-form-footer">
                <button class="button" type="submit">Save {{ $label }}</button>
                <a class="button button-secondary" href="{{ $listUrl }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
