@if ($errors->any())
    <div class="error-notice" role="alert">
        <strong>Please check the form.</strong>
        <ul>
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
