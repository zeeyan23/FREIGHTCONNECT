@extends('layouts.app')

@section('body-class', 'body.login-page')

@section('content')

<section class="auth-page">
    <div class="container">
        <div class="auth-wrapper">

            {{-- Left Side --}}
            <div class="auth-intro">

                <span class="auth-label">
                    FREIGHTCONNECT MARKETPLACE
                </span>

                <h1>
                    Welcome <span>Back.</span>
                </h1>

                <p>
                    Sign in to explore buyer and seller requirements,
                    connect with businesses and manage your enquiries.
                </p>

                <div class="auth-features">

                    <div class="auth-feature">
                        <div class="auth-feature-icon">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </div>
                        <div>
                            <strong>Explore Requirements</strong>
                            <span>Discover buying and selling opportunities.</span>
                        </div>
                    </div>

                    <div class="auth-feature">
                        <div class="auth-feature-icon">
                            <i class="fa-solid fa-comments"></i>
                        </div>
                        <div>
                            <strong>Connect With Businesses</strong>
                            <span>Communicate directly with other businesses.</span>
                        </div>
                    </div>

                    <div class="auth-feature">
                        <div class="auth-feature-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <strong>Secure Access</strong>
                            <span>Manage your marketplace conversations securely.</span>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Login Card --}}
            <div class="auth-card">

                <div class="auth-card-header">

                    <div class="auth-card-icon">
                        <i class="fa-solid fa-store"></i>
                    </div>

                    <div>
                        <h2>Marketplace Login</h2>
                        <p>Enter your credentials to continue.</p>
                    </div>

                </div>

                @if ($errors->any())
                    <div class="auth-alert auth-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('marketplace.login.submit') }}" method="POST">
                    @csrf

                    {{-- Email --}}
                    <div class="auth-form-group">
                        <label for="email">
                            Account Email <span>*</span>
                        </label>

                        <div class="auth-input-wrapper">
                            <i class="fa-regular fa-envelope"></i>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Enter your account email"
                                autocomplete="email"
                                value="{{ old('email') }}"
                                required
                            >
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="auth-form-group">

                        <div class="auth-label-row">
                            <label for="password">
                                Password <span>*</span>
                            </label>
                        </div>

                        <div class="auth-input-wrapper">
                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="auth-password-toggle"
                                onclick="toggleMarketplacePassword(this)"
                                aria-label="Show password"
                            >
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="auth-submit">
                        Sign In
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                </form>

                <div class="auth-register">
                    <div class="auth-register-content">
                        <i class="fa-solid fa-circle-info"></i>

                        <div>
                            <strong>New to FreightConnect Marketplace?</strong>
                            <p>
                                Submit a buyer or seller requirement to receive your Marketplace login credentials.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<script>
    function toggleMarketplacePassword(button) {
        const input = document.getElementById('password');
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
            button.setAttribute('aria-label', 'Hide password');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
            button.setAttribute('aria-label', 'Show password');
        }
    }
</script>

@endsection
