
@php
    $tradeMemberCredential = Auth::guard('trade_member')->user();
    $marketplaceUser = Auth::guard('marketplace')->user();

    $companyName = null;
    $isLoggedIn = false;

    // Trade Member login
    if ($tradeMemberCredential) {
        $isLoggedIn = true;

        $companyName = $tradeMemberCredential
            ->traderMemberAccount
            ?->company_name;
    }

    // Marketplace User login
    elseif ($marketplaceUser) {
        $isLoggedIn = true;

        // Check whether this Marketplace User belongs to
        // an approved Trade Member account.
        $account = $marketplaceUser->tradeMemberAccount;

        if (
            $account &&
            strtolower($account->application_status) === 'approved'
        ) {
            $companyName = $account->company_name;
        } else {
            // Non-Trade Member: get the latest company name
            // from their buyer and seller requirements.
            $buyer = $marketplaceUser->buyerRequirements()
                ->whereNotNull('company_name')
                ->latest('id')
                ->first(['company_name', 'created_at']);

            $seller = $marketplaceUser->sellerRequirements()
                ->whereNotNull('company_name')
                ->latest('id')
                ->first(['company_name', 'created_at']);

            if ($buyer && $seller) {
                $companyName = $buyer->created_at >= $seller->created_at
                    ? $buyer->company_name
                    : $seller->company_name;
            } else {
                $companyName = $buyer?->company_name
                    ?? $seller?->company_name;
            }
        }
    }

    $avatarInitial = filled($companyName)
        ? mb_strtoupper(mb_substr(trim($companyName), 0, 1))
        : null;
@endphp


<nav class="navbar navbar-expand-lg modern-navbar">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img
                src="{{ asset('images/logos/1.svg') }}"
                alt="FreightConnect"
                class="navbar-logo"
            >
        </a>
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarContent"
            aria-controls="navbarContent"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarContent">

            <div class="navbar-nav ms-auto align-items-lg-center">

                <a class="nav-link active" href="#">
                    Home
                </a>

                <a class="nav-link" href="#about">
                    About Us
                </a>

                <a class="nav-link" href="#benefits">
                    Benefits
                </a>

                <a class="nav-link" href="#membership">
                    Membership
                </a>

                <a class="nav-link" href="#newsSection">
                    Insights & Updates
                </a>

                <a class="nav-link" href="#faq">
                    FAQ
                </a>

                <a class="nav-link" href="#contact">
                    Contact
                </a>

                <a class="nav-link" href="#contact">
                    Contact
                </a>

                <div class="nav-item ms-lg-2 marketplace-avatar-wrapper">

                    <a
                        href="{{ $isLoggedIn ? route('marketplace.index') : route('marketplace.login') }}"
                        class="navbar-company-avatar text-decoration-none"
                        title="{{ $isLoggedIn ? ($companyName ?: 'Your account') : 'Login to Marketplace' }}"
                        aria-label="{{ $isLoggedIn ? 'Open Marketplace' : 'Go to Marketplace login' }}"
                    >
                        @if ($isLoggedIn && $avatarInitial)
                            {{ $avatarInitial }}
                        @else
                            <i class="fa-solid fa-user" aria-hidden="true"></i>
                        @endif
                    </a>

                    @if (!$isLoggedIn)
                        <div class="marketplace-login-tooltip" id="marketplaceLoginTooltip">
                            <span class="tooltip-message">
                                Already have a Trade Member account?
                            </span>
                            <a href="{{ route('marketplace.login') }}">Login here</a>
                            <span class="tooltip-arrow"></span>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.querySelector('.modern-navbar');

    if (!navbar) return;

    function handleNavbarScroll() {
        navbar.classList.toggle('scrolled', window.scrollY > 30);
    }

    handleNavbarScroll();

    window.addEventListener('scroll', handleNavbarScroll, {
        passive: true
    });

    const loginTooltip = document.getElementById('marketplaceLoginTooltip');

    if (loginTooltip) {
        setTimeout(function () {
            loginTooltip.classList.add('tooltip-hide');
        }, 6000);
    }
});

</script>