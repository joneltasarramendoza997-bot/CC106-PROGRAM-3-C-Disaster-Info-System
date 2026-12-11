<p class="muted">
    Posted <time datetime="{{ $announcement->created_at->toDateString() }}">{{ $announcement->created_at->format('F j, Y') }}</time>
    · {{ $announcement->posted_by }}
</p>
<p class="multiline">{{ $announcement->body }}</p>
