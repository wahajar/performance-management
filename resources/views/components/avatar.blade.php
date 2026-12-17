@props(['employee', 'size' => 48])

@if ($employee->photo_url)
    <img src="{{ $employee->photo_url }}" alt="{{ $employee->full_name }}"
         {{ $attributes->merge(['class' => 'avatar-img rounded-circle']) }}
         style="width: {{ $size }}px; height: {{ $size }}px;">
@else
    <span {{ $attributes->merge(['class' => 'avatar-initials rounded-circle']) }}
          style="width: {{ $size }}px; height: {{ $size }}px; font-size: {{ $size * 0.38 }}px;">
        {{ $employee->initials }}
    </span>
@endif
