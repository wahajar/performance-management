@extends('layouts.winners')
@section('title', 'The Best 3 Operators')

@section('content')

@php
    $order = [
        1 => 'order-1 order-md-2',
        2 => 'order-2 order-md-1',
        3 => 'order-3 order-md-3'
    ];

    $sizes = [1 => 160, 2 => 115, 3 => 115];
    $icons = [1 => 'gold', 2 => 'silver', 3 => 'bronze'];

    $medals = [
        1 => 'fa-medal',
        2 => 'fa-medal',
        3 => 'fa-medal'
    ];
@endphp

<style>
/* =========================================
   WINNERS PODIUM - FULL SCREEN DESIGN
========================================= */

.podium-wrap {
    --gold: #e5b83f;
    --silver: #aeb9c5;
    --bronze: #CD7F32;
    --navy: #14243d;

    position: relative;
    min-height: calc(100vh - 75px);
    width: 100%;
    padding: 45px 25px 30px;
    overflow: hidden;
    background:
        radial-gradient(ellipse at 50% 40%, rgba(255, 255, 255, .98), transparent 65%),
        linear-gradient(145deg, #f9fafc, #e9eef3);
    border-radius: 18px;
    isolation: isolate;
}

/* Decorative background */

.podium-wrap::before,
.podium-wrap::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    filter: blur(2px);
    pointer-events: none;
    z-index: -1;
}

.podium-wrap::before {
    width: 420px;
    height: 420px;
    background: radial-gradient(circle, rgba(229,184,63,.15), transparent 70%);
    top: 5%;
    left: 50%;
    transform: translateX(-50%);
}

.podium-wrap::after {
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, rgba(91,108,143,.12), transparent 70%);
    bottom: 0;
    right: -100px;
}

/* Header */

.podium-header {
    position: relative;
    text-align: center;
    margin-bottom: 35px;
    z-index: 2;
}

.podium-header .eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #b18a2c;
    background: rgba(229,184,63,.13);
    border: 1px solid rgba(229,184,63,.3);
    padding: 8px 18px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2.5px;
    text-transform: uppercase;
}

.podium-header h1 {
    color: var(--navy);
    font-size: clamp(30px, 4vw, 49px);
    font-weight: 900;
    letter-spacing: -1.8px;
    margin: 15px 0 8px;
}

.podium-header h1 span {
    color: #d2a52f;
}

.podium-header p {
    color: #788597;
    font-size: 14px;
    letter-spacing: .3px;
}

/* Stage */

.podium-stage {
    position: relative;
    max-width: 1150px;
    margin: 0 auto;
    padding: 25px 0 0;
    z-index: 2;
}

.podium-stage::before {
    content: "";
    position: absolute;
    bottom: 0;
    left: -10%;
    width: 120%;
    height: 2px;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(183,195,207,.6),
        transparent
    );
}

.podium-stage .row {
    min-height: 550px;
}

/* Individual position */

.podium-slot {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    height: 100%;
}

.podium-person {
    position: relative;
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 12px 8px 25px;
    transition: filter .3s ease;
    z-index: 3;
}

.podium-person:hover {
    filter: brightness(1.04);
}

.podium-first {
    padding-top: 0;
}

/* Floating medal */

.podium-medal {
    font-size: 34px;
    margin-bottom: 15px;
    animation: medalFloat 3s ease-in-out infinite;
}

.rank-1 .podium-medal {
    color: var(--gold);
    font-size: 46px;
    filter: drop-shadow(0 5px 9px rgba(229,184,63,.4));
}

.rank-2 .podium-medal {
    color: var(--silver);
}

.rank-3 .podium-medal {
    color: var(--bronze);
}

@keyframes medalFloat {
    0%, 100% { transform: translateY(0) rotate(-3deg); }
    50% { transform: translateY(-9px) rotate(3deg); }
}

/* Avatar */

.avatar-ring {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 8px;
    border-radius: 50%;
    background: rgba(255,255,255,.9);
    transition: box-shadow .4s ease, transform .4s ease;
}

.avatar-ring img,
.avatar-ring .avatar-initials {
    border-radius: 50%;
    object-fit: cover;
    display: block;
}

.ring-gold {
    border: 4px solid var(--gold);
    box-shadow:
        0 0 0 7px rgba(229,184,63,.15),
        0 15px 35px rgba(229,184,63,.25);
}

.ring-silver {
    border: 4px solid var(--silver);
    box-shadow:
        0 0 0 7px rgba(174,185,197,.16),
        0 12px 28px rgba(174,185,197,.2);
}

.ring-bronze {
    border: 4px solid var(--bronze);
    box-shadow:
        0 0 0 7px rgba(196,122,69,.15),
        0 12px 28px rgba(196,122,69,.2);
}

.podium-person:hover .avatar-ring {
    transform: scale(1.06);
}

/* Employee information */

.podium-person h5 {
    color: var(--navy);
    font-size: 17px;
    font-weight: 800;
    margin-top: 20px;
    margin-bottom: 7px;
    max-width: 100%;
    overflow-wrap: anywhere;
}

.employee-id {
    color: #8792a1;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .4px;
}

.score-badge {
    display: inline-block;
    padding: 9px 19px;
    border-radius: 30px;
    margin-top: 13px;
    font-size: 16px;
    font-weight: 900;
    letter-spacing: .5px;
    box-shadow: 0 5px 15px rgba(0,0,0,.08);
}

/* Podium blocks */

.podium-step {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    margin-top: auto;
    border-radius: 12px 12px 3px 3px;
    overflow: hidden;
    transform-origin: bottom;
    box-shadow:
        0 15px 30px rgba(31,48,68,.12),
        inset 0 1px 0 rgba(255,255,255,.8);
}

.podium-step::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        120deg,
        transparent 15%,
        rgba(255,255,255,.35) 48%,
        transparent 75%
    );
    transform: translateX(-100%);
    transition: transform .8s ease;
}

.podium-slot:hover .podium-step::before {
    transform: translateX(100%);
}

.podium-step span {
    position: relative;
    z-index: 1;
    font-size: 100px;
    line-height: 1;
    font-weight: 900;
    color: rgba(255,255,255,.9);
    text-shadow: 0 5px 12px rgba(0,0,0,.08);
}

.step-1 {
    height: 240px;
    background: linear-gradient(145deg, #f8dc7e, #d6a62d 65%, #b88b21);
    border: 1px solid rgba(255,255,255,.7);
}

.step-2 {
    height: 175px;
    background: linear-gradient(145deg, #e6ebef, #aeb9c5 65%, #8996a5);
    border: 1px solid rgba(255,255,255,.7);
}

.step-3 {
    height: 135px;
    background: linear-gradient(145deg, #E6B878, #B8793E 65%, #80451F);
    border: 1px solid rgba(255,255,255,.7);
}

/* Position labels */

.position-label {
    position: absolute;
    top: -13px;
    left: 50%;
    transform: translateX(-50%);
    padding: 6px 17px;
    border-radius: 20px;
    background: white;
    color: var(--navy);
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1.3px;
    white-space: nowrap;
    box-shadow: 0 4px 12px rgba(0,0,0,.08);
    z-index: 4;
}

.rank-1 .position-label {
    color: #a47b19;
}

/* Empty positions */

.podium-empty {
    opacity: .55;
}

.ring-empty {
    border: 3px dashed #c5cdd6;
    box-shadow: none;
}

.podium-empty .avatar-initials {
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
}

/* Replay button */

.podium-actions {
    position: relative;
    z-index: 5;
    text-align: center;
    margin-top: 35px;
}

.podium-replay {
    background: white;
    color: var(--navy);
    border: 1px solid #dce2e9;
    padding: 11px 22px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: .5px;
    box-shadow: 0 5px 15px rgba(30,45,65,.06);
    transition: all .3s ease;
}

.podium-replay:hover {
    background: var(--navy);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(20,36,61,.18);
}

/* Responsive */

@media (max-width: 767px) {
    .podium-wrap {
        padding: 30px 12px;
    }

    .podium-header {
        margin-bottom: 15px;
    }

    .podium-stage .row {
        min-height: auto;
        align-items: end !important;
    }

    .podium-person {
        padding-left: 2px;
        padding-right: 2px;
    }

    .podium-person h5 {
        font-size: 13px;
    }

    .employee-id {
        font-size: 10px;
    }

    .avatar-ring {
        padding: 5px;
    }

    .avatar-ring img,
    .avatar-ring .avatar-initials {
        max-width: 85px;
        max-height: 85px;
    }

    .podium-step span {
        font-size: 65px;
    }

    .step-1 { height: 170px; }
    .step-2 { height: 125px; }
    .step-3 { height: 95px; }

    .podium-medal {
        font-size: 25px;
    }

    .rank-1 .podium-medal {
        font-size: 34px;
    }

    .score-badge {
        padding: 7px 10px;
        font-size: 12px !important;
    }

    .position-label {
        font-size: 8px;
        padding: 5px 8px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .podium-medal {
        animation: none;
    }
}


/* =========================================
   PODIUM POSITIONING FIX
========================================= */

.podium-wrap {
    min-height: 100vh;
    padding-top: 35px;
    padding-bottom: 45px;
    overflow: hidden;
}

.podium-header {
    margin-bottom: 20px;
}

.podium-stage {
    position: relative;
    width: 100%;
    max-width: none;      /* was 1150px / 1200px */
    margin: 0;            /* was 0 auto */
    padding: 35px 0 0;
    z-index: 2;
}

.podium-stage .row {
    min-height: 620px;
    align-items: flex-end !important;
}

.podium-slot {
    justify-content: flex-end;
    min-height: 580px;
}

.podium-person {
    flex-shrink: 0;
    padding-bottom: 20px;
}

.podium-first {
    padding-top: 15px;
}

/* Give the champion more breathing room */

.rank-1 .podium-person {
    padding-bottom: 25px;
}

/* Prevent the podium bases from being clipped */

.podium-step {
    flex-shrink: 0;
    overflow: visible;
}

/* Keep position labels visible */

.position-label {
    top: -15px;
}

/* Responsive adjustment */

@media (max-width: 767px) {

    .podium-stage .row {
        min-height: 440px;
    }

    .podium-slot {
        min-height: 420px;
    }

    .podium-stage {
        padding-top: 15px;
    }

    .podium-person {
        padding-bottom: 15px;
    }

    .step-1 {
        height: 170px;
    }

    .step-2 {
        height: 125px;
    }

    .step-3 {
        height: 95px;
    }
}



/* =========================================
   FLOATING EMPLOYEE AVATARS
========================================= */

.avatar-ring {
    will-change: transform;
    animation: avatarFloat 3.5s ease-in-out infinite;
}

.rank-1 .avatar-ring {
    animation-duration: 3s;
    animation: avatarFloat 3.5s ease-in-out infinite;
}

.rank-2 .avatar-ring {
    animation-delay: .6s;
}

.rank-3 .avatar-ring {
    animation-delay: 1.2s;
}


@keyframes avatarFloat {
    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-13px);
    }
}

@media (prefers-reduced-motion: reduce) {
    .avatar-ring {
        animation: none;
    }
}


/* =========================================
   GOLDEN FALLING & FLOATING GLITTER
========================================= */

.sparkle-layer {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    pointer-events: none;
    z-index: 5;
}

.glitter-particle {
    position: absolute;
    top: -20px;
    left: var(--x);
    width: var(--size);
    height: var(--size);
    border-radius: 50%;
    background: #fac233;
    opacity: 0;
    box-shadow:
        0 0 5px rgba(255, 230, 0, 0.97),
        0 0 12px rgba(238, 175, 3, 0.93);

    animation:
        glitterFall var(--duration) linear var(--delay) infinite;
}

.glitter-particle.float {
    top: var(--y);
    animation-name: glitterFloat;
    animation-timing-function: ease-in-out;
}

.glitter-particle.star {
    width: var(--size);
    height: var(--size);
    border-radius: 0;
    background: #f4d477;
    transform: rotate(45deg);
    box-shadow: 0 0 12px rgba(239, 190, 64, .8);
}

.glitter-particle.star::before,
.glitter-particle.star::after {
    content: "";
    position: absolute;
    background: inherit;
    border-radius: 50%;
}

.glitter-particle.star::before {
    width: 2px;
    height: 220%;
    left: 50%;
    top: -60%;
    transform: translateX(-50%);
}

.glitter-particle.star::after {
    width: 220%;
    height: 2px;
    top: 50%;
    left: -60%;
    transform: translateY(-50%);
}

/* Falling particles */

@keyframes glitterFall {
    0% {
        transform: translate3d(0, -20px, 0) rotate(0deg);
        opacity: 0;
    }

    10% {
        opacity: var(--opacity);
    }

    50% {
        transform: translate3d(var(--drift), 50vh, 0) rotate(180deg);
    }

    85% {
        opacity: var(--opacity);
    }

    100% {
        transform: translate3d(calc(var(--drift) * -1), 110vh, 0) rotate(360deg);
        opacity: 0;
    }
}

/* Floating (twinkling) particles */

@keyframes glitterFloat {
    0%, 100% {
        transform: translate3d(0, 0, 0) scale(.6);
        opacity: 0;
    }

    25% {
        transform: translate3d(var(--drift), -22px, 0) scale(1);
        opacity: var(--opacity);
    }

    50% {
        transform: translate3d(calc(var(--drift) * -.6), -8px, 0) scale(1.25);
        opacity: calc(var(--opacity) * .5);
    }

    75% {
        transform: translate3d(calc(var(--drift) * .5), -30px, 0) scale(.9);
        opacity: var(--opacity);
    }
}

@media (prefers-reduced-motion: reduce) {
    .sparkle-layer {
        display: none;
    }
}



</style>

<div class="podium-wrap">

    {{-- GLITTER LAYER --}}

    <div class="sparkle-layer" id="sparkleLayer" aria-hidden="true"></div>

    {{-- HEADER --}}

    <div class="podium-header">
        <div class="eyebrow">
            <i class="fas fa-star"></i>
            Employee Recognition
            <i class="fas fa-star"></i>
        </div>

        <h1>THE <span>BEST 3</span> OPERATORS</h1>

        <p>
            Celebrating excellence, dedication and outstanding performance.
        </p>
    </div>

    {{-- PODIUM --}}

    <div class="podium-stage">

        <div class="row g-3 align-items-end justify-content-center">

            @foreach ($podium as $rank => $employee)

                <div class="col-4 col-md-4 {{ $order[$rank] ?? '' }}">

                    <div class="podium-slot rank-{{ $rank }}">

                        @if ($employee)

                            <div class="podium-person {{ $rank === 1 ? 'podium-first' : '' }}">

                                {{-- MEDAL --}}

                                <i class="fas {{ $medals[$rank] }} podium-medal"></i>

                                {{-- AVATAR --}}

                                <div class="avatar-ring ring-{{ $icons[$rank] }}">
                                    <x-avatar
                                        :employee="$employee"
                                        :size="$sizes[$rank]"
                                    />
                                </div>

                                {{-- EMPLOYEE DETAILS --}}

                                <h5>{{ $employee->full_name }}</h5>

                                <div class="employee-id">
                                    <i class="fas fa-id-badge me-1"></i>
                                    {{ $employee->matricule }}
                                </div>

                                {{--
                        <span
                            class="badge bg-{{ $employee->score_color }} score-badge"
                            data-score="{{ $employee->overall_score }}"
                        >
                            {{ number_format($employee->overall_score, 1) }}%
                        </span>
                        --}}

                            </div>

                        @else

                            <div class="podium-person podium-empty">

                                <i class="fas fa-medal podium-medal"></i>

                                <div class="avatar-ring ring-empty">
                                    <span
                                        class="avatar-initials rounded-circle bg-light text-muted"
                                        style="width: {{ $sizes[$rank] }}px; height: {{ $sizes[$rank] }}px;"
                                    >
                                        <i class="fas fa-user"></i>
                                    </span>
                                </div>

                                <h5>Awaiting Operator</h5>

                                <div class="employee-id">
                                    Position {{ $rank }}
                                </div>

                            </div>

                        @endif

                        {{-- PODIUM BASE --}}

                        <div class="podium-step step-{{ $rank }}">

                            <span>{{ $rank }}</span>

                            {{--
                    <div class="position-label">
                        @if ($rank === 1)
                            CHAMPION
                        @elseif ($rank === 2)
                            RUNNER UP
                        @else
                            THIRD PLACE
                        @endif
                    </div>
                    --}}

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

    {{-- ACTIONS --}}

    <div class="podium-actions">        

    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

{{-- GOLDEN GLITTER GENERATOR (separate so it works even if GSAP fails) --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const layer = document.getElementById('sparkleLayer');

    if (!layer) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const isMobile = window.innerWidth < 768;

    const FALLING_COUNT = isMobile ? 25 : 55;
    const FLOATING_COUNT = isMobile ? 15 : 35;

    const rand = (min, max) => Math.random() * (max - min) + min;

    function createParticle(type) {

        const el = document.createElement('span');

        el.className = 'glitter-particle';

        // About 1 in 4 particles is a 4-point star
        if (Math.random() < 0.25) {
            el.classList.add('star');
        }

        const size = rand(3, 8);

        el.style.setProperty('--x', rand(0, 100).toFixed(1) + '%');
        el.style.setProperty('--size', size.toFixed(1) + 'px');
        el.style.setProperty('--opacity', rand(0.5, 1).toFixed(2));
        el.style.setProperty('--drift', rand(-60, 60).toFixed(0) + 'px');

        if (type === 'float') {

            el.classList.add('float');

            el.style.setProperty('--y', rand(5, 90).toFixed(1) + '%');
            el.style.setProperty('--duration', rand(3, 7).toFixed(1) + 's');
            // Negative delay so particles are already mid-animation on load
            el.style.setProperty('--delay', (-rand(0, 7)).toFixed(1) + 's');

        } else {

            el.style.setProperty('--duration', rand(6, 13).toFixed(1) + 's');
            el.style.setProperty('--delay', (-rand(0, 13)).toFixed(1) + 's');

        }

        return el;
    }

    const fragment = document.createDocumentFragment();

    for (let i = 0; i < FALLING_COUNT; i++) {
        fragment.appendChild(createParticle('fall'));
    }

    for (let i = 0; i < FLOATING_COUNT; i++) {
        fragment.appendChild(createParticle('float'));
    }

    layer.appendChild(fragment);
});
</script>

{{-- PODIUM ANIMATION --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const wrap = document.querySelector('.podium-wrap');

    if (!wrap || typeof gsap === 'undefined') return;

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    let timeline;

    function animatePodium() {

        if (timeline) {
            timeline.kill();
        }

        gsap.killTweensOf(wrap.querySelectorAll(
            '.podium-person, .podium-step, .avatar-ring, .podium-medal, .score-badge'
        ));

        const people = wrap.querySelectorAll('.podium-person');
        const steps = wrap.querySelectorAll('.podium-step');

        // Reset elements

        gsap.set(people, {
            y: 35,
            opacity: 0
        });

        gsap.set(steps, {
            scaleY: 0,
            transformOrigin: 'bottom'
        });

        gsap.set(wrap.querySelectorAll('.avatar-ring'), {
            scale: 0.7,
            opacity: 0
        });

        gsap.set(wrap.querySelectorAll('.podium-medal'), {
            y: -25,
            opacity: 0
        });

        const badges = wrap.querySelectorAll('.score-badge');

        badges.forEach(badge => {
            badge.textContent = '0.0%';
        });

        timeline = gsap.timeline({
            defaults: {
                ease: 'power3.out'
            }
        });

        // Reveal podium blocks: second, third, then champion

        [2, 3, 1].forEach((rank, index) => {

            const position = `.rank-${rank}`;
            const delay = index * 0.3;

            timeline.to(`${position} .podium-step`, {
                scaleY: 1,
                duration: 0.85,
                ease: 'back.out(1.4)'
            }, delay);

            timeline.to(`${position} .podium-person`, {
                y: 0,
                opacity: 1,
                duration: 0.65
            }, delay + 0.35);

            timeline.to(`${position} .avatar-ring`, {
                scale: 1,
                opacity: 1,
                duration: 0.75,
                ease: 'back.out(1.8)'
            }, delay + 0.5);

            timeline.to(`${position} .podium-medal`, {
                y: 0,
                opacity: 1,
                duration: 0.65,
                ease: 'bounce.out'
            }, delay + 0.65);

            // Animated score counter

            const badge = wrap.querySelector(
                `${position} .score-badge`
            );

            if (badge) {

                const target = parseFloat(badge.dataset.score) || 0;

                const counter = { value: 0 };

                timeline.to(counter, {
                    value: target,
                    duration: 1.5,
                    ease: 'power2.out',

                    onUpdate: function () {
                        badge.textContent =
                            counter.value.toFixed(1) + '%';
                    }

                }, delay + 0.9);
            }

        });

        // Champion glow

        if (!reducedMotion) {

            timeline.call(function () {

                gsap.to('.rank-1 .avatar-ring', {
                    boxShadow:
                        '0 0 0 12px rgba(229,184,63,.12), 0 0 35px rgba(229,184,63,.4)',
                    repeat: -1,
                    yoyo: true,
                    duration: 1.5,
                    ease: 'sine.inOut'
                });

            });

        }

    }

    // Initial entrance

    if (reducedMotion) {

        gsap.set(wrap.querySelectorAll('.podium-person'), {
            opacity: 1,
            y: 0
        });

        gsap.set(wrap.querySelectorAll('.podium-step'), {
            scaleY: 1
        });

        gsap.set(wrap.querySelectorAll('.avatar-ring, .podium-medal'), {
            opacity: 1,
            scale: 1,
            y: 0
        });

    } else {

        animatePodium();

    }

    // Replay animation

    document.getElementById('replayPodium')
        ?.addEventListener('click', function () {

            gsap.killTweensOf('.rank-1 .avatar-ring');

            animatePodium();

        });

    // Hover interactions

    if (!reducedMotion) {

        wrap.querySelectorAll('.podium-person').forEach(person => {

            person.addEventListener('mouseenter', function () {

                gsap.to(person, {
                    y: -8,
                    duration: 0.35,
                    ease: 'power2.out'
                });

            });

            person.addEventListener('mouseleave', function () {

                gsap.to(person, {
                    y: 0,
                    duration: 0.35,
                    ease: 'power2.out'
                });

            });

        });

    }

});


document.addEventListener('DOMContentLoaded', function () {

    function replayPodiumAnimations() {

        const elements = document.querySelectorAll(
            '.winners-position, .winners-crown, .winners-avatar-gold'
        );

        elements.forEach(element => {
            element.style.animation = 'none';

            // Force browser to restart the animation
            void element.offsetWidth;

            element.style.animation = '';
        });
    }

    // Replay every 6 seconds
    setInterval(replayPodiumAnimations, 6000);

});

</script>

@endpush
