
<a href="{{ route('marketplace.index') }}"
   class="marketplace-float"
   aria-label="Open FreightConnect Marketplace">

    <span class="marketplace-float-back marketplace-float-back-2"></span>
    <span class="marketplace-float-back marketplace-float-back-1"></span>

    <span class="marketplace-float-front">
        <span class="marketplace-float-icon">
            <i class="fa-solid fa-plus"></i>
        </span>

        <span class="marketplace-float-label">
            <strong>Marketplace</strong>
            <small>Buyers & Sellers</small>
        </span>

        <span class="marketplace-float-arrow">
            <i class="fa-solid fa-arrow-right"></i>
        </span>
    </span>
</a>

<style>
    
.marketplace-float {
    position: fixed;
    left: 0;
    top: 46%;
    width: 195px;
    height: 76px;
    display: block;
    z-index: 1050;
    text-decoration: none;
    transform: translateX(-137px) translateY(-50%);
    transition: transform .35s cubic-bezier(.2,.8,.2,1);
}

.marketplace-float:hover,
.marketplace-float:focus-visible {
    transform: translateX(0) translateY(-50%);
}

.marketplace-float-back,
.marketplace-float-front {
    position: absolute;
    width: 195px;
    height: 70px;
    border-radius: 0 16px 16px 0;
}

.marketplace-float-back-2 {
    top: -5px;
    left: 10px;
    background: #16a878;
    opacity: .75;
    transform: rotate(-5deg);
}

.marketplace-float-back-1 {
    top: -2px;
    left: 5px;
    background: #173f67;
    transform: rotate(-2deg);
}

.marketplace-float-front {
    top: 0;
    left: 0;
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 11px 14px;
    color: #fff;
    background: linear-gradient(110deg, #173f67, #245b7c);
    box-shadow: 0 7px 22px rgba(15, 42, 68, .20);
    overflow: hidden;
}

.marketplace-float-icon {
    position: absolute;
    right: 12px;
    width: 43px;
    height: 43px;
    flex: 0 0 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #16a878;
    color: #fff;
    font-size: 20px;
    transition: transform .3s ease;
}

.marketplace-float-label {
    display: flex;
    flex-direction: column;
    gap: 4px;
    white-space: nowrap;
    opacity: 0;
    transform: translateX(-8px);
    transition: opacity .2s ease, transform .3s ease;
}

.marketplace-float-label strong {
    font-size: 14px;
    font-weight: 700;
}

.marketplace-float-label small {
    color: rgba(255,255,255,.75);
    font-size: 11px;
}

.marketplace-float-arrow {
    margin-left: auto;
    opacity: 0;
    transition: opacity .2s ease;
}

.marketplace-float:hover .marketplace-float-icon,
.marketplace-float:focus-visible .marketplace-float-icon {
    transform: rotate(90deg);
}

.marketplace-float:hover .marketplace-float-icon,
.marketplace-float:focus-visible .marketplace-float-icon {
    right: auto;
    left: 13px;
}

.marketplace-float:hover .marketplace-float-label,
.marketplace-float:focus-visible .marketplace-float-label,
.marketplace-float:hover .marketplace-float-arrow,
.marketplace-float:focus-visible .marketplace-float-arrow {
    opacity: 1;
    transform: translateX(0);
}

.marketplace-float:hover .marketplace-float-front,
.marketplace-float:focus-visible .marketplace-float-front {
    padding-left: 67px;
}

@media (max-width: 576px) {
    .marketplace-float {
        top: auto;
        bottom: 95px;
        transform: translateX(-137px);
    }

    .marketplace-float:hover,
    .marketplace-float:focus-visible {
        transform: translateX(0);
    }
}

@media (prefers-reduced-motion: reduce) {
    .marketplace-float,
    .marketplace-float * {
        transition: none !important;
    }
}

</style>
