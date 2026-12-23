<a href="{{ route('marketplace.login') }}"
   class="marketplace-float"
   aria-label="Open FreightConnect Marketplace">

    <span class="marketplace-float-back marketplace-float-back-2" aria-hidden="true"></span>
    <span class="marketplace-float-back marketplace-float-back-1" aria-hidden="true"></span>

    <span class="marketplace-float-front">
        <span class="marketplace-float-icon" aria-hidden="true">
            <i class="fa-solid fa-plus"></i>
        </span>

        <span class="marketplace-float-label">
            <strong>Marketplace</strong>
            <small>Buyers &amp; Sellers</small>
        </span>

        <span class="marketplace-float-arrow" aria-hidden="true">
            <i class="fa-solid fa-arrow-right"></i>
        </span>
    </span>
</a>

<style>
.marketplace-float,
.marketplace-float * {
    box-sizing: border-box;
}

.marketplace-float {
    --mp-width: 222px;
    --mp-peek: 66px;
    --mp-height: 76px;
    /* Brand colors — swap --mp-back-2 to #e07148 / #c85a32 for the exact orange look */
    --mp-navy-dark: #102e4c;
    --mp-navy: #173f67;
    --mp-blue-peek: #4e80b5;
    --mp-teal: #245b7c;
    --mp-green: #16a878;
    --mp-green-light: #22c78f;

    position: fixed;
    left: 0;
    top: 46%;
    width: var(--mp-width);
    height: var(--mp-height);
    display: block;
    z-index: 1050;
    text-decoration: none;
    -webkit-tap-highlight-color: transparent;
    transform: translateX(calc(var(--mp-peek) - var(--mp-width))) translateY(-50%);
    transition: transform .4s cubic-bezier(.22, 1, .36, 1);
}

.marketplace-float:hover,
.marketplace-float:focus-visible {
    outline: none;
    transform: translateX(10px) translateY(-50%);
}

/* Shared organic squircle shape for all 3 stacked cards */
.marketplace-float-back,
.marketplace-float-front {
    position: absolute;
    inset: 0;
    width: var(--mp-width);
    height: var(--mp-height);
    border-radius: 30px 34px 32px 28px / 28px 30px 32px 28px;
    transform-origin: center center;
}

/* Back-most card (peeks top-right, tilted slightly clockwise like the image) */
.marketplace-float-back-2 {
    background: linear-gradient(135deg, var(--mp-green) 0%, var(--mp-green-light) 100%);
    opacity: .92;
    transform: translate(10px, -11px) rotate(6deg);
    box-shadow: 0 6px 18px rgba(15, 42, 68, .18);
    transition: transform .45s cubic-bezier(.22, 1, .36, 1), opacity .3s ease;
}

/* Middle card (peeks top-left, tilted slightly counter-clockwise like the image) */
.marketplace-float-back-1 {
    background: linear-gradient(135deg, var(--mp-blue-peek) 0%, var(--mp-navy-dark) 100%);
    opacity: .95;
    transform: translate(-2px, -6px) rotate(-4deg);
    box-shadow: 0 6px 16px rgba(15, 42, 68, .22);
    transition: transform .45s cubic-bezier(.22, 1, .36, 1);
}

.marketplace-float:hover .marketplace-float-back-2,
.marketplace-float:focus-visible .marketplace-float-back-2 {
    transform: translate(12px, -13px) rotate(7.5deg);
}

.marketplace-float:hover .marketplace-float-back-1,
.marketplace-float:focus-visible .marketplace-float-back-1 {
    transform: translate(-4px, -7px) rotate(-5deg);
}

/* Main front card */
.marketplace-float-front {
    display: flex;
    align-items: center;
    padding: 0 20px 0 68px;
    color: #fff;
    background: linear-gradient(115deg, var(--mp-navy) 0%, var(--mp-teal) 100%);
    border: 1px solid rgba(255, 255, 255, .18);
    box-shadow:
        0 12px 28px rgba(15, 42, 68, .28),
        inset 0 1px 0 rgba(255, 255, 255, .24);
    overflow: hidden;
    transition: box-shadow .3s ease;
}

.marketplace-float:hover .marketplace-float-front,
.marketplace-float:focus-visible .marketplace-float-front {
    box-shadow:
        0 16px 36px rgba(15, 42, 68, .36),
        inset 0 1px 0 rgba(255, 255, 255, .28);
}

.marketplace-float:focus-visible .marketplace-float-front {
    outline: 2px solid var(--mp-green-light);
    outline-offset: 3px;
}

/* Plus icon — rests on the peeking right edge, glides smoothly left on hover */
.marketplace-float-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--mp-green), var(--mp-green-light));
    color: #fff;
    font-size: 18px;
    box-shadow: 0 4px 12px rgba(22, 168, 120, .38);
    transform: translate(152px, -50%) rotate(0deg);
    transition: transform .4s cubic-bezier(.22, 1, .36, 1), box-shadow .3s ease;
}

.marketplace-float:hover .marketplace-float-icon,
.marketplace-float:focus-visible .marketplace-float-icon {
    transform: translate(0, -50%) rotate(90deg);
    box-shadow: 0 4px 14px rgba(22, 168, 120, .48);
}

/* Subtle pulsing ring while resting */
.marketplace-float-icon::after {
    content: '';
    position: absolute;
    inset: -3px;
    border-radius: 50%;
    border: 2px solid rgba(34, 199, 143, .5);
    opacity: 0;
    animation: mp-pulse 2.8s ease-out infinite;
    pointer-events: none;
}

.marketplace-float:hover .marketplace-float-icon::after,
.marketplace-float:focus-visible .marketplace-float-icon::after {
    animation: none;
    opacity: 0;
}

@keyframes mp-pulse {
    0% {
        transform: scale(.95);
        opacity: .75;
    }
    70%, 100% {
        transform: scale(1.3);
        opacity: 0;
    }
}

/* Label */
.marketplace-float-label {
    display: flex;
    flex-direction: column;
    gap: 2px;
    white-space: nowrap;
    opacity: 0;
    transform: translateX(-10px);
    transition: opacity .25s ease .06s, transform .35s cubic-bezier(.22, 1, .36, 1) .04s;
}

.marketplace-float-label strong {
    font-size: 14.5px;
    font-weight: 700;
    letter-spacing: .01em;
    line-height: 1.2;
}

.marketplace-float-label small {
    color: rgba(255, 255, 255, .8);
    font-size: 11px;
    font-weight: 500;
    letter-spacing: .02em;
}

/* Arrow */
.marketplace-float-arrow {
    margin-left: auto;
    font-size: 13px;
    color: rgba(255, 255, 255, .92);
    opacity: 0;
    transform: translateX(-6px);
    transition: opacity .25s ease .1s, transform .35s cubic-bezier(.22, 1, .36, 1) .1s;
}

.marketplace-float:hover .marketplace-float-label,
.marketplace-float:focus-visible .marketplace-float-label,
.marketplace-float:hover .marketplace-float-arrow,
.marketplace-float:focus-visible .marketplace-float-arrow {
    opacity: 1;
    transform: translateX(0);
}

/* Mobile */
@media (max-width: 576px) {
    .marketplace-float {
        top: auto;
        bottom: 92px;
        transform: translateX(calc(var(--mp-peek) - var(--mp-width)));
    }

    .marketplace-float:hover,
    .marketplace-float:focus-visible {
        transform: translateX(8px);
    }
}

@media (prefers-reduced-motion: reduce) {
    .marketplace-float,
    .marketplace-float *,
    .marketplace-float-icon::after {
        transition: none !important;
        animation: none !important;
    }
}
</style>