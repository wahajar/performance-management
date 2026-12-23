
document.querySelector('input[name="photo"]').addEventListener('change', function () {
    if (this.files[0] && this.files[0].size > 2 * 1024 * 1024) {
        alert('The photo must not be larger than 2 MB.');
        this.value = '';
    }
});

/* Hover lift on podium cards */
.podium-person {
    transition: transform 0.3s ease;
    will-change: transform;
}
.podium-person:hover {
    transform: translateY(-6px);
}

/* Pulsing glow on the 1st place avatar ring */
.podium-first .avatar-ring {
    animation: podiumGlow 2.4s ease-in-out infinite;
}
@keyframes podiumGlow {
    0%, 100% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.45); }
    50%      { box-shadow: 0 0 0 12px rgba(255, 193, 7, 0); }
}

/* Respect reduced motion */
@media (prefers-reduced-motion: reduce) {
    .podium-first .avatar-ring { animation: none; }
    .podium-person { transition: none; }
}

