@if (session('import_errors'))
    @php($importErrors = session('import_errors'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-triangle-exclamation me-2"></i>
        <strong>{{ count($importErrors) }} row(s) skipped:</strong>
        <ul class="mb-0 mt-2">
            @foreach (array_slice($importErrors, 0, 20) as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
        @if (count($importErrors) > 20)
            <div class="mt-2 small">...and {{ count($importErrors) - 20 }} more.</div>
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
