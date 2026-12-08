<div class="page-actions">
    <div>
        <h2 style="margin: 0;">{{ $title }}</h2>

        @isset($subtitle)
            <p class="text-muted" style="margin: 5px 0 0;">
                {{ $subtitle }}
            </p>
        @endisset
    </div>

    @isset($route)
        <a href="{{ $route }}" class="btn btn-primary">
            + {{ $buttonText ?? 'Tambah Data' }}
        </a>
    @endisset
</div>