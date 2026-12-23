@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-navy">Dashboard</h1>
            <p class="text-muted mb-0">Top 3 performing Operators by overall score.</p>
        </div>
        <a href="{{ route('employees.index') }}" class="btn btn-navy view-employees-btn">
    <i class="fas fa-users"></i>
    <span>View All Operators</span>
</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-navy"><i class="fas fa-trophy me-2 text-warning"></i>Top 3 Operators Podium</h6>
        </div>
        <div class="card-body podium-wrap">
            @php
                $order = [1 => 'order-1 order-md-2', 2 => 'order-2 order-md-1', 3 => 'order-3 order-md-3'];
                $sizes = [1 => 130, 2 => 100, 3 => 90];
                $icons = [1 => 'gold', 2 => 'silver', 3 => 'bronze'];
            @endphp

            <div class="row g-4 align-items-end justify-content-center">
                @foreach ($podium as $rank => $employee)
                    <div class="col-12 col-md-4 {{ $order[$rank] }}">
                        <div class="podium-slot rank-{{ $rank }} text-center">
                            @if ($employee)
                                <div class="podium-person {{ $rank === 1 ? 'podium-first' : '' }}">
                                    @if ($rank === 1)
                                        <i class="fas fa-crown crown mb-2"></i>
                                    @elseif ($rank === 2)
                                        <i class="fas fa-medal podium-medal crown-silver mb-2"></i>
                                    @elseif ($rank === 3)
                                        <i class="fas fa-medal podium-medal crown-bronze mb-2"></i>
                                    @endif
                                    <div class="avatar-ring ring-{{ $icons[$rank] }}">
                                        <x-avatar :employee="$employee" :size="$sizes[$rank]" />
                                    </div>
                                    <h5 class="mt-3 mb-1 fw-bold text-navy">{{ $employee->full_name }}</h5>
                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-id-badge me-1"></i>{{ $employee->matricule }}
                                    </div>
                                    <span class="badge bg-{{ $employee->score_color }} score-badge {{ $rank === 1 ? 'fs-5' : 'fs-6' }}"
                                        data-score="{{ $employee->overall_score }}">
                                        {{ number_format($employee->overall_score, 1) }}%
                                    </span>
                                </div>
                            @else
                                <div class="podium-person podium-empty text-muted">
                                    <div class="avatar-ring ring-empty">
                                        <span class="avatar-initials rounded-circle bg-light text-muted"
                                              style="width: {{ $sizes[$rank] }}px; height: {{ $sizes[$rank] }}px;">
                                            <i class="fas fa-user"></i>
                                        </span>
                                    </div>
                                    <p class="mt-3 mb-0 small">Awaiting Operator</p>
                                </div>
                            @endif

                            <div class="podium-step step-{{ $rank }}">
                                <span>{{ $rank }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if (! $podium[1])
                <div class="text-center mt-4">
                    <p class="text-muted">No Operators yet. Add your first Operator to build the podium.</p>
                    <a href="{{ route('employees.create') }}" class="btn btn-navy">
                        <i class="fas fa-plus me-1"></i> Add Operator
                    </a>
                </div>
            @endif
        </div>
    </div>
    @push('scripts')
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const podium = document.querySelector('.podium-wrap');
    if (!podium || typeof gsap === 'undefined') return;

    // Respect users who prefer reduced motion
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    // Reveal order: 3rd -> 2nd -> 1st
    [3, 2, 1].forEach((rank, i) => {
        const slot = podium.querySelector(`.rank-${rank}`);
        if (!slot) return;

        const start  = i * 0.5;
        const step   = slot.querySelector('.podium-step');
        const person = slot.querySelector('.podium-person');
        const badge  = slot.querySelector('.score-badge');
        const crown  = slot.querySelector('.crown, .crown-silver, .crown-bronze');

        // 1. Podium step rises from its base
        tl.from(step, {
            scaleY: 0,
            transformOrigin: '50% 100%',
            duration: 0.8,
            ease: 'back.out(1.2)'
        }, start);

        if (person) {
            // 2. Employee card pops in
            tl.from(person, {
                y: -40,
                opacity: 0,
                scale: 0.85,
                duration: 0.6,
                ease: 'back.out(1.7)'
            }, start + 0.4);

            // 3. Inner info staggers in
            tl.from(person.querySelectorAll('.avatar-ring, h5, .text-muted, .score-badge'), {
                y: 14,
                opacity: 0,
                scale: 0.9,
                duration: 0.45,
                stagger: 0.12,
                ease: 'back.out(2)'
            }, start + 0.6);
        }

        // 4. Crown drops in
        if (crown) {
            tl.from(crown, {
                y: -30,
                rotation: -20,
                opacity: 0,
                duration: 0.6,
                ease: 'bounce.out'
            }, start + 0.7);
        }

        // 5. Score counts up
        if (badge) {
            const target = parseFloat(badge.dataset.score) || 0;
            const counter = { value: 0 };
            badge.textContent = '0.0%';

            tl.to(counter, {
                value: target,
                duration: 1.2,
                ease: 'power1.out',
                onUpdate: () => {
                    badge.textContent = counter.value.toFixed(1) + '%';
                }
            }, start + 0.9);
        }
    });

    // 6. Continuous float on the 1st place crown after intro completes
    tl.call(() => {
        const firstCrown = podium.querySelector('.podium-first .crown');
        if (firstCrown) {
            gsap.to(firstCrown, {
                y: -6,
                duration: 1.2,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut'
            });
        }
    });
});
</script>
@endpush
@endsection
