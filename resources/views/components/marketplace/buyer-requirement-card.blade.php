
@props([
    'requirement',
    'showActions' => true,
])


@php
    $productImage = $requirement->product_image
        ? (str_starts_with($requirement->product_image, 'http')
            ? $requirement->product_image
            : asset('storage/' . $requirement->product_image))
        : null;

    $reference = 'PR-' . str_pad($requirement->id, 4, '0', STR_PAD_LEFT);

    $lookingFor = $requirement->looking_for ?? [];

    if (is_string($lookingFor)) {
        $lookingFor = json_decode($lookingFor, true) ?? [];
    }

    if (!is_array($lookingFor)) {
        $lookingFor = [];
    }
@endphp


<div class="buyer-card">

    {{-- Top Header --}}
    <div class="buyer-card-header">
        <div class="buyer-card-type">
            <div class="requirement-status-badge status-{{ $requirement->display_status }}">
                @if ($requirement->display_status === 'closing_soon')
                    <i class="fa-solid fa-clock"></i> Closing Soon
                @elseif ($requirement->display_status === 'closed')
                    <i class="fa-solid fa-lock"></i> Closed
                @else
                    <i class="fa-solid fa-circle-check"></i> Open
                @endif
            </div>
            <i class="fa-solid fa-cart-shopping"></i>
            Purchase Requirement
        </div>

        <!-- <div class="buyer-new-enquiry">
            <span></span>
            New Enquiry
        </div> -->
    </div>

    {{-- Company Information --}}
    <div class="buyer-company-section">

        @if ($requirement->company_logo)
            <img
                src="{{ route('company.logo', ['filename' => basename($requirement->company_logo)]) }}"
                alt="Company Logo"
                class="buyer-company-logo">
        @else
            <div class="company-logo-placeholder">
                <i class="fa-solid fa-building"></i>
            </div>
        @endif

        <div class="buyer-company-details">
            <h3>{{ $requirement->company_name }}</h3>

            <div class="buyer-company-meta">
                @if ($requirement->is_trade_member)
                    <span class="membership-badge trade-member buyer-company-country">
                        <i class="fa-solid fa-circle-check"></i> Trade Member
                    </span>
                @else
                    <span class="membership-badge non-trade-member buyer-company-country">
                        <i class="fa-solid fa-user"></i> Non-Trade Member
                    </span>
                @endif

                <div class="buyer-company-country">
                    <i class="fa-solid fa-location-dot"></i>
                    {{ $requirement->country }}
                </div>
            </div>
        </div>

        <div class="buyer-posted-details">
            <div>
                <i class="fa-regular fa-clock"></i>
                Posted: {{ $requirement->created_at->format('d M Y') }}
            </div>
            <div class="buyer-reference">
                Ref: {{ $reference }}
            </div>
        </div>

    </div>

    {{-- Product Information --}}
    <div class="buyer-product-section">

        <div class="buyer-product-image">
            @if($productImage)
                <img src="{{ $productImage }}"
                     alt="{{ $requirement->product_commodity }}">
            @else
                <div class="buyer-product-placeholder">
                    <i class="fa-solid fa-box-open"></i>
                </div>
            @endif
        </div>

        <div class="buyer-product-details">
            <h3>{{ $requirement->product_commodity }}</h3>

            <p>
                {{ $requirement->product_specifications ?: 'Product specifications not provided.' }}
            </p>

            <div class="buyer-looking-for">
                <i class="fa-solid fa-users"></i>
                <strong>Looking for:</strong>

                {{ !empty($lookingFor) ? implode(' / ', (array) $lookingFor) : 'Trade Partners' }}

                @if (!empty($requirement->looking_for_other))
                    / {{ $requirement->looking_for_other }}
                @endif
            </div>

            
        </div>

    </div>

    <div class="buyer-product-meta">

        <div class="buyer-meta-item">
            <i class="fa-solid fa-boxes-stacked"></i>
            <strong>
                {{ number_format((float) $requirement->required_quantity, 0) }}
                {{ $requirement->unit_of_measurement }}
            </strong>
            <small>Quantity</small>
        </div>

        <div class="buyer-meta-item">
            <i class="fa-solid fa-globe"></i>
            <strong>{{ $requirement->country_of_origin ?: 'N/A' }}</strong>
            <small>From</small>
        </div>

        <div class="buyer-meta-item">
            <i class="fa-solid fa-location-arrow"></i>
            <strong>{{ $requirement->country_of_supply ?: 'N/A' }}</strong>
            <small>To</small>
        </div>

    </div>
    {{-- Additional Requirements --}}
    @if($requirement->additional_requirements)
        <div class="buyer-additional-section">
            <div class="buyer-additional-title">
                <i class="fa-solid fa-list-check"></i>
                Additional Requirements:
            </div>

            <p>{{ $requirement->additional_requirements }}</p>
        </div>
    @endif

    {{-- Privacy and Enquiry --}}
    <div class="buyer-card-actions">

        <div class="buyer-privacy-note">
            <i class="fa-solid fa-shield-halved"></i>
            <p>
                Contact details will be shared<br>
                upon mutual agreement.
            </p>
        </div>
        @if($showActions && $requirement->isAcceptingEnquiries())
        <form
            action="{{ route('marketplace.chat.start', [
                'type' => 'buyer',
                'requirementId' => $requirement->id,
            ]) }}"
            method="POST"
        >
            @csrf

            <button type="submit" class="buyer-reply-button">
                <i class="fa-solid fa-reply"></i>
                Reply to Enquiry
                <i class="fa-solid fa-arrow-right buyer-arrow"></i>
            </button>
        </form>
        @endif
    </div>

    {{-- Decorative FreightConnect Footer --}}
    <div class="buyer-card-footer">
        <svg viewBox="0 0 700 48" preserveAspectRatio="none">
            <path d="M0 5 C150 30 250 45 390 25 C510 7 600 2 700 0 L700 48 L0 48 Z"
                  fill="#DDF3EA"/>
            <path d="M0 0 C180 35 300 40 450 14 C550 -2 620 2 700 0"
                  fill="none" stroke="#F7A52B" stroke-width="7"/>
            <path d="M0 9 C180 43 320 43 470 17 C570 0 630 4 700 3"
                  fill="none" stroke="#16A878" stroke-width="3"/>
        </svg>
    </div>

</div>

