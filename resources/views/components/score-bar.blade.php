@props(['value', 'label' => null, 'height' => 8])

@php($color = \App\Models\Employee::colorFor($value))

<div>
    @if ($label)
        <div class="d-flex justify-content-between small mb-1">
            <span class="text-muted">{{ $label }}</span>
            <span class="fw-semibold">{{ number_format($value, 0) }}%</span>
        </div>
    @endif
    <div class="progress" style="height: {{ $height }}px;" role="progressbar"
         aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar bg-{{ $color }}" style="width: {{ $value }}%"></div>
    </div>
</div>
