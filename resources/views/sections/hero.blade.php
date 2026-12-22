@php
    $isLoggedIn = Auth::guard('trade_member')->check()
        || Auth::guard('marketplace')->check();
@endphp

<section class="hero-section">
    <div class="container">
        <div class="crane-image-container">
            <div class="crane-stage">
                <img
                    src="../images/hero/container_img.png"
                    alt="Industrial Crane"
                    class="crane-img">
                <div
                    class="container-flashlight"
                    aria-label="Reveal the container interior"
                ></div>
            </div>
        </div>
        <div class="hero-content">
            <h1 class="mb-0">
                BUILT <span class="hero-to">TO</span> CONNECT
            </h1>
            <p class="hero-description">
                CONNECTING TRADE, <br class="d-none d-md-block">
                LOGISTICS AND BUSINESS <br class="d-none d-md-block">
                OPPORTUNITIES
            </p>
            <div class="hero-actions
                        d-flex
                        flex-column flex-md-row
                        align-items-stretch align-items-md-center
                        justify-content-between
                        gap-3">
                <div class="hero-actions-left
                            d-flex
                            flex-column flex-sm-row
                            gap-2">

                    @if ($isLoggedIn)
                        <a href="{{ route('marketplace.index') }}"
                            class="hero-btn primary-btn">
                                Access My Marketplace
                        </a>
                    @else
                        <a href="#"
                        class="hero-btn primary-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#buyerSupplierModal">
                            Submit trade enquiry
                        </a>
                    @endif

                    <a href="#"
                       class="hero-btn primary-btn">
                        Request freight qoutes
                        <!-- <span class="arrow">→</span> -->
                    </a>
                </div>
                <div class="hero-actions-right">

                    <a href="#membership"
                       class="hero-btn primary-btn" data-bs-toggle="modal" data-bs-target="#membershipTypeModal">
                        Apply for membership
                        <!-- <span class="arrow">→</span> -->
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>