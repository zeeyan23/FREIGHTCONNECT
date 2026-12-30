@extends('layouts.app')

@section('body-class', 'body.login-page')

@section('content')

<section class="auth-page">
  <div class="container">
    <div class="signup-wrapper">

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

      {{-- Right Side --}}
      <div class="auth-forms">
        {{-- Login Card --}}
        <div class="auth-card login-card" id="loginCard" hidden>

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

                <input type="email" id="email" name="email" placeholder="Enter your account email" autocomplete="email" value="{{ old('email') }}" required>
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

                <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>

                <button type="button" class="auth-password-toggle" onclick="toggleMarketplacePassword(this)" aria-label="Show password">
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
                            <strong>Don't have an account yet?</strong>

                            <p>
                                Please
                                <button
                                    type="button"
                                    class="auth-switch-link"
                                    onclick="switchAuthCard('register')">
                                    sign up here.
                                </button>
                            </p>
                        </div>

                    </div>
             </div>

        </div>

        {{-- Register Card --}}
        <div class="auth-card register-card" id="registerCard">

            <div class="auth-card-header">

            <div class="auth-card-icon">
                <i class="fa-solid fa-store"></i>
            </div>

            <div>
                <h2>Marketplace Signup</h2>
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

            <!-- company details started -->

            <section class="membership-form-section">
                <div class="container">

                @auth('trade_member')
                <div class="d-flex justify-content-end mb-3">
                    <form action="{{ route('trade-member.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="fa-solid fa-right-from-bracket me-2"></i>
                        Logout
                    </button>
                    </form>
                </div>
                @endauth
                @php
                $tradeMember = auth('trade_member')->user()?->traderMemberAccount;
                @endphp
                <form action="{{ route('trade-buyer.store') }}" method="POST" enctype="multipart/form-data" id="buyerForm">
                    @csrf

                    <div class="form-card">

                    @if($tradeMember)
                    <div class="row g-4">

                        <!-- Company Name -->
                        <div class="col-md-6">
                        <label for="company_name" class="form-label">
                            Company Name <span>*</span>
                        </label>

                        <input type="text" id="company_name" name="company_name" class="form-control" value="{{ $tradeMember?->company_name ?? '' }}" required>
                        </div>

                        <div class="col-md-6">
                        <label for="company_website">
                            Company Website
                        </label>

                        <input type="url" class="form-control" id="company_website" name="company_website" value="{{ $tradeMember?->company_website ?? '' }}">
                        </div>

                        @if ($tradeMember && $tradeMember->company_logo)
                        <div class="mb-4 company-logo-preview">
                        <label class="form-label fw-semibold">Company Logo</label>

                        <div>
                            <img src="{{ route('trade-member.company-logo') }}" alt="Company Logo" style="width: 120px; height: 120px; object-fit: contain; border: 1px solid #dee2e6; border-radius: 8px; padding: 8px;">
                        </div>
                        </div>
                        @endif

                        <!-- Country -->
                        <div class="col-md-6">
                        <label for="country" class="form-label">
                            Country <span>*</span>
                        </label>

                        <select class="form-control" placeholder="Enter country" name="country" id="country" required>
                            <option value="" disabled {{ !$tradeMember?->country ? 'selected' : '' }}>
                            Select Country
                            </option>

                            <option value="{{ $code }}" {{ $tradeMember?->country === $code ? 'selected' : '' }}>
                            {{ $country }}
                            </option>
                        </select>
                        </div>

                        <!-- City -->
                        <div class="col-md-6">
                        <label for="city" class="form-label">
                            City <span>*</span>
                        </label>

                        <input type="text" id="city" name="city" class="form-control" value="{{ $tradeMember?->city ?? '' }}" required>
                        </div>

                        <!-- Contact Person -->
                        <div class="col-md-6">
                        <label for="contact_person_name" class="form-label">
                            Contact Person Name <span>*</span>
                        </label>

                        <input type="text" id="contact_person_name" name="contact_person_name" class="form-control" value="{{ old('contact_person', $tradeMember?->contact_person) }}" required>
                        </div>

                        <!-- Business Email -->
                        <div class="col-md-6">
                        <label for="business_email" class="form-label">
                            Business Email <span>*</span>
                            @if(auth('trade_member')->user()?->email_verified_at)

                            <span class="badge text-bg-success">Verified</span>
                            @endif
                        </label>

                        <input type="email" id="business_email" name="business_email" class="form-control" value="{{ $tradeMember?->business_email ?? '' }}" required>

                        <small class="text-muted">
                            A company email address is preferred. Email verification required.
                        </small>
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-6">
                        <label for="phone_number" class="form-label">
                            Phone Number <span>*</span>
                        </label>

                        <input type="tel" id="phone_number" name="phone_number" class="form-control" placeholder="Enter your phone number" value="{{ old('phone', $tradeMember?->phone) }}" required>

                        <input type="hidden" name="phone_full" id="phone_full" value="{{ old('phone_full', $tradeMember?->phone_full) }}">

                        <input type="hidden" name="phone_dial_code" id="phone_dial_code" value="{{ old('phone_dial_code', $tradeMember?->phone_dial_code) }}">

                        <small class="text-muted">
                            Phone number verification required.
                        </small>
                        </div>

                        @if(!empty($tradeMember?->business_types))

                        <div class="col-md-12">
                        <label class="form-label">Trader Type</label>

                        <p class="text-muted small">
                            Select all roles that apply to your business.
                        </p>

                        <div class="option-grid">

                            @foreach($tradeMember->business_types as $type)

                            @if(trim(strip_tags($type)) !== 'Other')
                            <label class="choice-option">
                            <input type="checkbox" name="trader_type[]" value="{{ $type }}" checked>
                            <span>{{ $type }}</span>
                            </label>
                            @endif

                            @endforeach

                            @if(!empty(trim($tradeMember->business_type_other ?? '')))
                            <div class="other-option-wrapper">
                            <input type="text" class="form-control" name="trader_type_other" value="{{ $tradeMember->business_type_other }}" placeholder="Please specify">
                            </div>
                            @endif

                        </div>
                        </div>

                        @endif

                    </div>
                    @else
                    <div class="row g-4">
                        <!-- Company Name -->
                        <div class="col-md-6">
                        <label for="company_name" class="form-label">
                            Company Name <span>*</span>
                        </label>

                        <input type="text" id="company_name" name="company_name" class="form-control" placeholder="Enter your company name" required>
                        </div>

                        <div class="col-md-6">
                        <label for="company_website">
                            Company Website
                        </label>

                        <input type="url" class="form-control" id="company_website" name="company_website" placeholder="https://example.com">
                        </div>

                        <div class="col-md-6">
                        <label for="company_logo">
                            Company Logo
                        </label>

                        <input type="file" class="form-control" id="company_logo" name="company_logo" accept=".jpg,.jpeg,.png,.webp">

                        <p class="text-muted small">
                            Upload JPG, PNG or WEBP. Maximum size: 2 MB.
                        </p>
                        </div>
                        <!-- Country -->
                        <div class="col-md-6">
                        <label for="country" class="form-label">
                            Country <span>*</span>
                        </label>

                        <select class="form-control" placeholder="Enter country" name="country" id="country" required>
                            <option value="" disabled selected>
                            Select Country
                            </option>

                            @foreach($countries as $code => $country)
                            <option value="{{ $code }}">
                            {{ $country }}
                            </option>
                            @endforeach
                        </select>
                        </div>

                        <!-- City -->
                        <div class="col-md-6">
                        <label for="city" class="form-label">
                            City <span>*</span>
                        </label>

                        <input type="text" id="city" name="city" class="form-control" placeholder="Enter your city" required>
                        </div>

                        <div class="col-md-6">
                        <label for="contact_person_name" class="form-label">
                            Contact Person Name <span>*</span>
                        </label>

                        <input type="text" id="contact_person_name" name="contact_person_name" class="form-control" placeholder="Enter contact person's full name" required>
                        </div>

                        <!-- Business Email -->
                        <div class="col-md-6">
                        <label for="business_email" class="form-label">
                            Business Email <span>*</span>
                        </label>

                        <input type="email" id="business_email" name="business_email" class="form-control" placeholder="name@company.com" required>

                        {{-- Email availability feedback --}}
                        @if(!auth('trade_member')->check())
                        <small id="business-email-feedback" class="d-block mt-1" aria-live="polite"></small>
                        @endif

                        @if(!auth('trade_member')->user()?->email_verified_at)
                        <small class="text-muted membership-agreement-text">
                            Verify the
                            <a href="javascript:void(0);" class="verify-business-email">
                            email here.
                            </a>
                        </small>
                        @endif

                        @error('business_email')
                        <small class="text-danger d-block mt-1">
                            {{ $message }}
                        </small>
                        @enderror
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-6">
                        <label for="phone_number" class="form-label">
                            Phone Number <span>*</span>
                        </label>

                        <input type="tel" id="phone_number" name="phone_number" class="form-control" placeholder="Enter your phone number" required>
                        <input type="hidden" name="phone_full" id="phone_full">
                        <input type="hidden" name="phone_dial_code" id="phone_dial_code">

                        <small class="text-muted">
                            Phone number verification required.
                        </small>
                        </div>

                        <!-- Trader Type -->
                        <div class="col-md-12">
                        <label class="form-label">
                            Trader Type <span>*</span>
                        </label>

                        <p class="text-muted small">
                            Select all roles that apply to your business.
                        </p>

                        <div class="row g-3">
                            @php
                            $businessOptions = [
                            'Supplier / Seller' => 'business_supplier',
                            'Buyer' => 'business_buyer',
                            'Manufacturer' => 'business_manufacturer',
                            'Trader' => 'business_trader',
                            'Distributor' => 'business_distributor',
                            'Wholesaler' => 'business_wholesaler',
                            'Importer' => 'business_importer',
                            'Exporter' => 'business_exporter',
                            'Sourcing Company' => 'business_sourcing',
                            'Other' => 'business_other',
                            ];
                            @endphp

                            @foreach($businessOptions as $value => $id)
                            <div class="col-md-6 {{ $value === 'Other' ? 'business-type-other' : '' }}">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="trader_type[]" id="{{ $id }}" value="{{ $value }}" {{ in_array($value, old('trader_type', $guestBusinessTypes ?? [])) ? 'checked' : '' }}>

                                <label class="form-check-label" for="{{ $id }}">
                                {{ $value }}
                                </label>
                            </div>

                            @if($value === 'Other')
                            <input type="text" class="form-control mt-2 other-specify-input" name="trader_type_other" placeholder="Please specify" maxlength="255">
                            @endif
                            </div>
                            @endforeach
                        </div>
                        </div>
                    </div>
                    @endif

                    </div>

                    <div class="membership-agreement">
                    <label class="membership-agreement-label">
                        <input type="checkbox" id="information_accuracy_declaration" name="information_accuracy_declaration" value="1" required>

                        <span class="membership-custom-check">
                        <i class="fa-solid fa-check"></i>
                        </span>
                        <span class="membership-agreement-text">
                        Permission to share the inquiry and relevant company details with selected or matched paid members
                        <strong>*</strong>
                        </span>
                    </label>

                    <!-- Verification Authorization -->
                    <label class="membership-agreement-label">
                        <input type="checkbox" id="verification_authorization" name="verification_authorization" value="1" required>
                        <span class="membership-custom-check">
                        <i class="fa-solid fa-check"></i>
                        </span>
                        <span class="membership-agreement-text">
                        Agreement that the platform facilitates introductions and does not guarantee transactions
                        <strong>*</strong>
                        </span>
                    </label>

                    </div>

                    <!-- Submit -->
                    <div class="form-submit d-flex flex-column align-items-center gap-2">

                    <p class="text-center text-black fw-bold mb-0">
                        By submitting the application you confirm that the information provided is accurate
                    </p>

                    <button type="submit" class="btn w-100 submit-btn">
                        Submit Application
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                    </div>
                </form>
                </div>
            </section>

            </form>

            <div class="auth-register">
                    <div class="auth-register-content">

                        <i class="fa-solid fa-circle-info"></i>

                        <div>
                            <strong>Already have an account?</strong>

                            <p>
                                Please
                                <button
                                    type="button"
                                    class="auth-switch-link"
                                    onclick="switchAuthCard('login')">
                                    login here.
                                </button>
                            </p>
                        </div>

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

function switchAuthCard(type) {

    const loginCard = document.getElementById('loginCard');
    const registerCard = document.getElementById('registerCard');

    const activeCard = type === 'login'
        ? loginCard
        : registerCard;

    const inactiveCard = type === 'login'
        ? registerCard
        : loginCard;

    // Hide the inactive card
    inactiveCard.hidden = true;
    inactiveCard.classList.remove('slide-up');

    // Show the selected card
    activeCard.hidden = false;

    // Restart the animation
    activeCard.classList.remove('slide-up');

    void activeCard.offsetWidth;

    activeCard.classList.add('slide-up');

    // Scroll to the top of the selected card
    activeCard.scrollIntoView({
        behavior: window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches ? 'instant' : 'smooth',
        block: 'start'
    });
}

</script>

@endsection