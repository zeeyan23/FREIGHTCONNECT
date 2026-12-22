
@props([
    'requirement',
    'showActions' => true,
])

@php
    $reference = 'SR-' . str_pad($requirement->id, 4, '0', STR_PAD_LEFT);

    $lookingFor = $requirement->looking_for ?? [];

    if (is_string($lookingFor)) {
        $lookingFor = json_decode($lookingFor, true) ?? [];
    }

    $productImage = $requirement->getAttribute('product_image');

    $productImageUrl = $productImage
        ? (str_starts_with($productImage, 'http')
            ? $productImage
            : asset('storage/' . $productImage))
        : null;
@endphp

<div class="seller-card">

    {{-- Header --}}
    <div class="seller-card-header">

        <div class="seller-brand">
            <div class="requirement-status-badge status-{{ $requirement->display_status }}">
                @if ($requirement->display_status === 'closing_soon')
                    <i class="fa-solid fa-clock"></i> Closing Soon
                @elseif ($requirement->display_status === 'closed')
                    <i class="fa-solid fa-lock"></i> Closed
                @else
                    <i class="fa-solid fa-circle-check"></i> Open
                @endif
            </div>
            <span>Freight<span>Connect</span></span>
            <div class="seller-brand-line"></div>
        </div>

        <!-- <div class="seller-new-enquiry">
            New Enquiry
        </div> -->

    </div>

    {{-- Company Details --}}
    <div class="seller-company-section">

        @if ($requirement->company_logo)
            <img
                src="{{ route('company.logo', ['filename' => basename($requirement->company_logo)]) }}"
                alt="Company Logo"
                class="seller-company-logo">
        @else
            <div class="company-logo-placeholder">
                <i class="fa-solid fa-building"></i>
            </div>
        @endif

        <div class="seller-company-details">
            <h3>{{ $requirement->company_name }}</h3>

            <div class="seller-company-meta">
                @if ($requirement->is_trade_member)
                    <span class="membership-badge trade-member buyer-company-country">
                        <i class="fa-solid fa-circle-check"></i> Trade Member
                    </span>
                @else
                    <span class="membership-badge non-trade-member buyer-company-country">
                        <i class="fa-solid fa-user"></i> Non-Trade Member
                    </span>
                @endif

                <p>
                    <i class="fa-solid fa-location-dot"></i>
                    {{ $requirement->country }}
                </p>
            </div>
        </div>

        <div class="seller-enquiry-label">
            <i class="fa-solid fa-file-circle-check"></i>
            SELLER ENQUIRY
        </div>

    </div>

    {{-- Product Details --}}
    <div class="seller-product-section">

        <div class="seller-product-image">

            @if($productImageUrl)
                <img src="{{ $productImageUrl }}"
                     alt="{{ $requirement->product_commodity }}">
            @else
                <div class="seller-product-placeholder">
                    <i class="fa-solid fa-box-open"></i>
                </div>
            @endif

        </div>

        <div class="seller-product-details">

            <h3>{{ $requirement->product_commodity }}</h3>

            <p>
                {{ $requirement->product_specifications ?: 'Product specifications not provided.' }}
            </p>

            <div class="seller-looking-for">
                <i class="fa-solid fa-users"></i>
                <strong>Looking for:</strong>

                {{ !empty($lookingFor) ? implode(' / ', (array) $lookingFor) : 'Trade Partners' }}

                @if (!empty($requirement->looking_for_other))
                    / {{ $requirement->looking_for_other }}
                @endif
            </div>

        </div>

    </div>

    {{-- Quantity and Countries --}}
    <div class="seller-meta-section">
        <div class="seller-meta-item">
            <i class="fa-solid fa-boxes-stacked"></i>
            <small>Available Quantity</small>
            <strong>
                {{ number_format((float) $requirement->available_quantity, 0) }}
                {{ $requirement->unit_of_measurement }}
            </strong>
        </div>

        <div class="seller-meta-item">
            <i class="fa-solid fa-globe"></i>
            <small>Country of Origin</small>
            <strong>{{ $requirement->origin_country ?: 'N/A' }}</strong>
        </div>

        <div class="seller-meta-item">
            <i class="fa-solid fa-location-arrow"></i>
            <small>Country of Supply</small>
            <strong>{{ $requirement->destination_country ?: 'N/A' }}</strong>
        </div>

        <div class="seller-meta-item">
            <i class="fa-solid fa-earth-asia"></i>
            <small>Target Market</small>
            <strong>Not specified</strong>
        </div>
    </div>

    {{-- Additional Requirements --}}
    @if($requirement->additional_requirements)

        <div class="seller-additional-section">

            <div class="seller-additional-title">
                <i class="fa-solid fa-list-check"></i>
                Additional Requirements
            </div>

            <p>{{ $requirement->additional_requirements }}</p>

        </div>

    @endif

    {{-- Privacy and Reply --}}
    <div class="seller-card-actions">

        <div class="seller-privacy-note">
            <i class="fa-solid fa-shield-halved"></i>

            <p>
                Contact details will be shared<br>
                upon mutual agreement.
            </p>
        </div>

        @if($showActions && $requirement->isAcceptingEnquiries())
        <form
            action="{{ route('marketplace.chat.start', [
                'type' => 'seller',
                'requirementId' => $requirement->id,
            ]) }}"
            method="POST"
        >
            @csrf

            <button type="submit" class="seller-reply-button">
                <i class="fa-solid fa-reply"></i>
                Reply to Enquiry
                <i class="fa-solid fa-arrow-right seller-arrow"></i>
            </button>
        </form>
        @endif

    </div>

    {{-- Branded Footer --}}
    <div class="seller-card-footer">

        <svg viewBox="0 0 700 55" preserveAspectRatio="none">

            <path d="M0 0 C150 20 260 50 430 27 C550 10 630 12 700 5 L700 55 L0 55Z"
                  fill="#e3f3ed"/>

            <path d="M0 4 C180 35 300 48 460 20 C570 0 640 8 700 2"
                  stroke="#F49A27" stroke-width="7" fill="none"/>

            <path d="M0 12 C180 44 300 53 460 27 C570 8 640 16 700 10"
                  stroke="#087EAD" stroke-width="3" fill="none"/>

            <path d="M0 34 C200 55 400 55 700 35 L700 55 L0 55Z"
                  fill="#092B62"/>

        </svg>

    </div>

</div>

