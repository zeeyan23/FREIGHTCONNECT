@extends('layouts.app')

@section('body-class', 'freight-forwarding-page')

@section('content')

<div class="requirements-page">

    <div class="requirements-header">
        <div>
            <h1>Trade Requirements</h1>
            <p class="trade-member-notice">
                Are you a Trade Member?
                <a href="{{ route('marketplace.login') }}">Login here</a>
                to submit your requirements directly to the marketplace.
            </p>
        </div>
    </div>

    <div class="requirements-switcher">

        <button
            type="button"
            class="requirement-tab active"
            data-target="buyer"
            aria-selected="true"
        >
            <span class="tab-icon">
                <i class="fa-solid fa-cart-shopping"></i>
            </span>
            <span class="tab-content">
                <strong>Buyer</strong>
                <small>Find products and materials</small>
            </span>
            <i class="fa-solid fa-arrow-right tab-arrow"></i>
        </button>

        <button
            type="button"
            class="requirement-tab"
            data-target="supplier"
            aria-selected="false"
        >
            <span class="tab-icon">
                <i class="fa-solid fa-boxes-stacked"></i>
            </span>
            <span class="tab-content">
                <strong>Supplier</strong>
                <small>Offer products and materials</small>
            </span>
            <i class="fa-solid fa-arrow-right tab-arrow"></i>
        </button>

    </div>

    <div class="requirement-form-container">

        <div class="requirement-form-panel active" id="buyer">
            @include('search.buyers')
        </div>

        <div class="requirement-form-panel" id="supplier" hidden>
            @include('search.suppliers')
        </div>

    </div>

</div>

<style>
.requirements-page {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
    padding: 25px 20px 45px;
}

.requirements-header {
    margin-bottom: 28px;
}

.requirements-eyebrow {
    display: inline-block;
    margin-bottom: 9px;
    color: #16a085;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.8px;
}

.requirements-header h1 {
    margin: 0 0 8px;
    font-size: clamp(24px, 4vw, 32px);
    font-weight: 750;
    color: var(--text-primary, inherit);
}

.requirements-header p {
    margin: 0;
    color: var(--text-secondary, #888);
    font-size: 14px;
    line-height: 1.6;
}

/* Form switcher */

.requirements-switcher {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 25px;
}

.requirement-tab {
    position: relative;
    display: flex;
    align-items: center;
    gap: 15px;
    width: 100%;
    min-width: 0;
    padding: 18px;
    border: 1px solid rgba(128, 128, 128, 0.2);
    border-radius: 14px;
    background: var(--card-bg, rgba(128, 128, 128, 0.05));
    color: inherit;
    text-align: left;
    cursor: pointer;
    transition: all 0.2s ease;
}

.requirement-tab:hover {
    border-color: #0056da;
    transform: translateY(-2px);
}

.requirement-tab.active {
    border: 1.5px solid #16a085;
    background: #D9E4F2;
    box-shadow: 0 4px 18px rgba(22, 160, 133, 0.08);
}

.tab-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 48px;
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: rgba(128, 128, 128, 0.1);
    color: #0056da;
    font-size: 19px;
}

.requirement-tab.active .tab-icon {
    background: rgba(22, 160, 133, 0.14);
}

.tab-content {
    display: flex;
    flex: 1;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.tab-content strong {
    font-size: 15px;
    font-weight: 700;
}

.tab-content small {
    color: var(--text-secondary, #888);
    font-size: 12px;
    line-height: 1.4;
}

.tab-arrow {
    color: #16a085;
    font-size: 14px;
    opacity: 0;
    transition: opacity 0.2s ease;
}

.requirement-tab.active .tab-arrow {
    opacity: 1;
}

/* Form area */

.requirement-form-container {
    width: 100%;
    min-width: 0;
}

.requirement-form-panel {
    width: 100%;
    min-width: 0;
    animation: requirementFade 0.25s ease;
}

.requirement-form-panel[hidden] {
    display: none !important;
}

.trade-member-notice {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 14px;
    padding: 10px 15px;
    border: 1px solid rgba(59, 130, 246, 0.2);
    border-radius: 8px;
    background: rgba(59, 130, 246, 0.07);
    color: #b8c7dc;
    font-size: 13px;
    line-height: 1.6;
}

.trade-member-notice a {
    color: #60a5fa;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.2s ease;
}

.trade-member-notice a:hover {
    color: #93c5fd;
    text-decoration: underline;
}

@media (max-width: 576px) {
    .trade-member-notice {
        display: flex;
        width: 100%;
        font-size: 12px;
        padding: 10px 12px;
    }
}

@keyframes requirementFade {
    from {
        opacity: 0;
        transform: translateY(6px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */

@media (max-width: 600px) {
    .requirements-page {
        padding: 18px 12px 30px;
    }

    .requirements-header {
        margin-bottom: 20px;
    }

    .requirements-switcher {
        gap: 9px;
        margin-bottom: 20px;
    }

    .requirement-tab {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 11px;
        border-radius: 12px;
    }

    .tab-icon {
        width: 40px;
        height: 40px;
        flex-basis: 40px;
        font-size: 16px;
        border-radius: 10px;
    }

    .tab-content strong {
        font-size: 13px;
    }

    .tab-content small {
        font-size: 10px;
    }

    .tab-arrow {
        position: absolute;
        top: 14px;
        right: 12px;
        font-size: 11px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const tabs = document.querySelectorAll('.requirement-tab');
    const panels = document.querySelectorAll('.requirement-form-panel');

    tabs.forEach(function (tab) {

        tab.addEventListener('click', function () {

            const target = tab.dataset.target;

            tabs.forEach(function (item) {
                const isActive = item === tab;

                item.classList.toggle('active', isActive);
                item.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            panels.forEach(function (panel) {
                const isActive = panel.id === target;

                panel.hidden = !isActive;
                panel.classList.toggle('active', isActive);
            });

        });

    });

});
</script>

@endsection