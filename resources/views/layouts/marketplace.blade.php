
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Marketplace') - FreightConnect</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --market-primary: #173f67;
            --market-bg: #f5f7fa;
            --market-sidebar: #ffffff;
            --market-text: #243447;
            --market-muted: #788797;
            --market-border: #e8edf2;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--market-bg);
            color: var(--market-text);
            font-family: Arial, sans-serif;
        }

        .marketplace-wrapper {
            min-height: 100vh;
        }

        /* Sidebar */

        .market-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: var(--market-sidebar);
            border-right: 1px solid var(--market-border);
            padding: 25px 18px;
            z-index: 1000;
            transition: transform .3s ease;
        }

        .market-logo {
            padding: 5px 12px 30px;
            border-bottom: 1px solid var(--market-border);
            margin-bottom: 25px;
        }

        .market-logo img {
            max-width: 185px;
            max-height: 55px;
            object-fit: contain;
        }

        .sidebar-heading {
            font-size: 11px;
            font-weight: 700;
            color: #9aa6b2;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 6px;
            border-radius: 8px;
            color: #647386;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar-link:hover {
            background: #f2f6fa;
            color: var(--market-primary);
        }

        .sidebar-link.active {
            background: #eaf2f9;
            color: var(--market-primary);
            font-weight: 700;
        }

        .sidebar-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
            border-top: 1px solid var(--market-border);
            padding-top: 18px;
        }

        /* Main area */

        .market-main {
            margin-left: 255px;
            min-height: 100vh;
        }

        .market-topbar {
            height: 75px;
            background: #fff;
            border-bottom: 1px solid var(--market-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .market-topbar-title {
            font-size: 15px;
            font-weight: 600;
        }

        .market-content {
            padding: 35px;
        }

        .sidebar-toggle {
            display: none;
            border: 0;
            background: transparent;
            font-size: 24px;
        }

        .sidebar-overlay {
            display: none;
        }

        /* Responsive */

        @media (max-width: 991px) {
            .market-sidebar {
                transform: translateX(-100%);
            }

            .market-sidebar.show {
                transform: translateX(0);
            }

            .market-main {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.35);
                z-index: 999;
            }

            .market-content {
                padding: 22px 16px;
            }

            .market-topbar {
                padding: 0 18px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="marketplace-wrapper">

    {{-- Sidebar --}}
    <aside class="market-sidebar" id="marketSidebar">

        <div class="market-logo">
            <a href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}"
                     alt="FreightConnect">
            </a>
        </div>

        <div class="sidebar-heading">Marketplace</div>

        <nav>
            @if(request()->routeIs('marketplace.buyers'))

                <a href="{{ route('marketplace.buyers') }}"
                class="sidebar-link active">
                    <span class="sidebar-icon">🛒</span>
                    Buyer Requirements
                </a>

            @elseif(request()->routeIs('marketplace.seller'))

                <a href="{{ route('marketplace.seller') }}"
                class="sidebar-link active">
                    <span class="sidebar-icon">📦</span>
                    Seller Requirements
                </a>

            @endif
        </nav>

        <div class="sidebar-bottom">
            <a href="{{ url('/') }}" class="sidebar-link">
                <span class="sidebar-icon">←</span>
                Back to Website
            </a>
        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Main content --}}
    <main class="market-main">

        <header class="market-topbar">

            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" id="sidebarToggle"
                        type="button" aria-label="Toggle navigation">
                    ☰
                </button>

                <span class="market-topbar-title">
                    FreightConnect Marketplace
                </span>
            </div>

            <div class="small text-muted">
                Global Trade Network
            </div>

        </header>

        <section class="market-content">
            @yield('content')
        </section>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const sidebar = document.getElementById('marketSidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    function closeSidebar() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    }

    toggle.addEventListener('click', function () {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    });

    overlay.addEventListener('click', closeSidebar);
</script>

@stack('scripts')

</body>
</html>
