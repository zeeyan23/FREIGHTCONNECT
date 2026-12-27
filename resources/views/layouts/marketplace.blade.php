
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Marketplace') - FreightConnect</title>
    
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/layouts/marketplace.css') }}?v={{ filemtime(public_path('css/layouts/marketplace.css')) }}">
    <!-- Buyer Requirement Card CSS -->
    <link rel="stylesheet" href="{{ asset('css/icards/buyer-requirement.css') }}?v={{ filemtime(public_path('css/icards/buyer-requirement.css')) }}">

    <!-- Seller Requirement Card CSS -->
    <link rel="stylesheet" href="{{ asset('css/icards/seller-requirement.css') }}?v={{ filemtime(public_path('css/icards/seller-requirement.css')) }}">

    @stack('styles')
</head>

<body>

<div class="marketplace-wrapper">

    <!-- Sidebar -->
    <aside class="market-sidebar" id="marketSidebar">

        <!-- Company logo -->
        <div class="market-logo">
            <a href="#">
                <img
                    id="marketplaceCompanyLogo"
                    src="{{ $sidebarLogo
                        ? route('company.logo', ['filename' => basename($sidebarLogo)])
                        : asset('images/logos/1.svg') }}"
                    alt="Company Logo">
            </a>
        </div>

        <!-- Navigation -->
        
        <!-- Navigation -->
        <div class="sidebar-heading">Marketplace</div>
            @php
                $marketplaceUser = Auth::guard('marketplace')->user();
                $isTradeMember = $marketplaceUser?->isTradeMember() ?? false;
            @endphp
            
            <nav>
                <a href="{{ route('marketplace.index') }}"
                    class="sidebar-link {{ request()->routeIs('marketplace.index') ? 'active' : '' }}">
                        <span class="sidebar-icon">
                            <i class="fa-solid fa-house"></i>
                        </span>
                        <span>Marketplace Home</span>
                </a>
                <a href="{{ route('marketplace.my-requirements') }}"
                class="sidebar-link {{ request()->routeIs('marketplace.my-requirements') ? 'active' : '' }}">
                    <span class="sidebar-icon">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </span>
                    <span>My Requirements</span>
                </a>

                <a href="{{ route('marketplace.chats.index') }}"
                class="sidebar-link {{ request()->routeIs('marketplace.chats.*', 'marketplace.chat.show') ? 'active' : '' }}">
                    <span class="sidebar-icon">
                        <i class="fa-solid fa-comments"></i>
                    </span>
                    <span>Chats</span>
                </a>
                @if ($isTradeMember)
                    <a href="{{ route('marketplace.buyers') }}"
                    class="sidebar-link {{ request()->routeIs('marketplace.buyers') ? 'active' : '' }}">
                        <span class="sidebar-icon">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </span>
                        <span>Other Buyers' Requirements</span>
                    </a>

                    <a href="{{ route('marketplace.seller') }}"
                    class="sidebar-link {{ request()->routeIs('marketplace.seller') ? 'active' : '' }}">
                        <span class="sidebar-icon">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </span>
                        <span>Other Sellers' Requirements</span>
                    </a>
                @else
                    <div class="sidebar-link disabled">
                        <span class="sidebar-icon">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </span>
                        <span>Other Buyers' Requirements</span>
                    </div>
                    <small class="membership-notice">
                        <i class="fa-solid fa-lock"></i>
                        Become a Trade Member to view requirements.
                    </small>

                    <div class="sidebar-link disabled">
                        <span class="sidebar-icon">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </span>
                        <span>Other Sellers' Requirements</span>
                    </div>
                    <small class="membership-notice">
                        <i class="fa-solid fa-lock"></i>
                        Become a Trade Member to view requirements.
                    </small>
                @endif
            </nav>



        <!-- Back to website -->
        <div class="sidebar-bottom">
            <a href="{{ url('/') }}"
               aria-label="Back to Website"
               title="Back to Website">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Go back</span>
            </a>
        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main content -->
    <main class="market-main">

        <!-- Topbar -->
        <header class="market-topbar">

            <div class="market-topbar-left">

                <button class="sidebar-toggle"
                        id="sidebarToggle"
                        type="button"
                        aria-label="Toggle navigation">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <div class="market-topbar-title">
                        FreightConnect Marketplace
                    </div>
                    <div class="market-topbar-subtitle">
                        Global Trade • Business Connections
                    </div>
                </div>

            </div>

            <div class="company-logo">
                <img src="{{ asset('images/logos/1.svg') }}"
                     alt="FreightConnect">
            </div>

        </header>

        <!-- Page content -->
        <section class="market-content">
            @yield('content')
        </section>

    </main>

</div>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Sidebar functionality -->
<script>
    const sidebar = document.getElementById('marketSidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    function closeSidebar() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    }

    if (toggle && sidebar && overlay) {

        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', closeSidebar);

    }
</script>

@stack('scripts')

</body>
</html>
