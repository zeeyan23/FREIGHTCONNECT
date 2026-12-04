
@props(['requirement'])

@php
    $productImage = $requirement->product_image
        ? (str_starts_with($requirement->product_image, 'http')
            ? $requirement->product_image
            : asset('storage/' . $requirement->product_image))
        : null;

    $reference = 'PR-' . str_pad($requirement->id, 4, '0', STR_PAD_LEFT);
@endphp

<div class="buyer-card">

    {{-- Top Header --}}
    <div class="buyer-card-header">
        <div class="buyer-card-type">
            <span class="buyer-cart-icon">🛒</span>
            Purchase Requirement
        </div>

        <div class="buyer-new-enquiry">
            <span></span>
            New Enquiry
        </div>
    </div>

    {{-- Company Information --}}
    <div class="buyer-company-section">

        <div class="buyer-company-logo">
            <svg viewBox="0 0 64 64" fill="none">
                <path d="M8 55V29L22 17V55M22 55V9L40 3V55M40 55V25L56 17V55"
                      stroke="#2864B5" stroke-width="3"
                      stroke-linejoin="round"/>
                <path d="M14 35H17M14 42H17M28 17H33M28 26H33M28 35H33M28 44H33M47 30H51M47 38H51"
                      stroke="#2864B5" stroke-width="2"/>
            </svg>
            <span class="buyer-company-flag">🌐</span>
        </div>

        <div class="buyer-company-details">
            <h3>{{ $requirement->company_name }}</h3>

            <div class="buyer-company-country">
                <span>📍</span>
                {{ $requirement->country }}
            </div>
        </div>

        <div class="buyer-posted-details">
            <div>
                <span class="buyer-clock">◷</span>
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
                    <span>📦</span>
                </div>
            @endif
        </div>

        <div class="buyer-product-details">
            <h3>{{ $requirement->product_commodity }}</h3>

            <p>
                {{ $requirement->product_specifications ?: 'Product specifications not provided.' }}
            </p>

            <div class="buyer-product-meta">

                <div class="buyer-meta-item">
                    <span class="buyer-meta-icon">▣</span>
                    <strong>
                        {{ number_format((float) $requirement->required_quantity, 0) }}
                        {{ $requirement->unit_of_measurement }}
                    </strong>
                    <small>Quantity</small>
                </div>

                <div class="buyer-meta-item">
                    <span class="buyer-meta-icon">◎</span>
                    <strong>{{ $requirement->country_of_origin ?: 'N/A' }}</strong>
                    <small>From</small>
                </div>

                <div class="buyer-meta-item">
                    <span class="buyer-meta-icon">🌐</span>
                    <strong>{{ $requirement->country_of_supply ?: 'N/A' }}</strong>
                    <small>To</small>
                </div>

            </div>
        </div>

    </div>

    {{-- Additional Requirements --}}
    @if($requirement->additional_requirements)
        <div class="buyer-additional-section">
            <div class="buyer-additional-title">
                <span>▤</span>
                Additional Requirements:
            </div>

            <p>{{ $requirement->additional_requirements }}</p>
        </div>
    @endif

    {{-- Privacy and Enquiry --}}
    <div class="buyer-card-actions">

        <div class="buyer-privacy-note">
            <span class="buyer-shield">✓</span>
            <p>
                Contact details will be shared<br>
                upon mutual agreement.
            </p>
        </div>

        <button type="button"
                class="buyer-reply-button"
                data-requirement-id="{{ $requirement->id }}">
            <span>●</span>
            Reply to Enquiry
            <span class="buyer-arrow">›</span>
        </button>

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

@push('styles')
<style>
    .buyer-card {
        width: 100%;
        background: #fff;
        border: 1px solid #dce5f0;
        border-radius: 17px;
        padding: 10px 12px 0;
        overflow: hidden;
        box-shadow: 0 3px 13px rgba(22, 55, 90, .09);
        color: #172b50;
        font-family: Arial, sans-serif;
    }

    .buyer-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 9px;
    }

    .buyer-card-type {
        display: flex;
        align-items: center;
        gap: 7px;
        background: #dce9ff;
        color: #123c80;
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .buyer-cart-icon {
        font-size: 14px;
    }

    .buyer-new-enquiry {
        display: flex;
        align-items: center;
        gap: 6px;
        background: #079b60;
        color: white;
        border-radius: 30px;
        padding: 5px 11px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .buyer-new-enquiry span {
        width: 7px;
        height: 7px;
        background: #b9ffcf;
        border-radius: 50%;
    }

    .buyer-company-section {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        padding: 2px 1px 10px;
        border-bottom: 1px solid #dce5f0;
    }

    .buyer-company-logo {
        position: relative;
        width: 49px;
        height: 49px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #e3edff;
        padding: 7px;
    }

    .buyer-company-logo svg {
        width: 100%;
        height: 100%;
    }

    .buyer-company-flag {
        position: absolute;
        bottom: -2px;
        right: -3px;
        font-size: 15px;
        background: white;
        border-radius: 50%;
    }

    .buyer-company-details {
        flex: 1;
        min-width: 0;
    }

    .buyer-company-details h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 5px;
        color: #172747;
        line-height: 1.2;
    }

    .buyer-company-country {
        font-size: 12px;
        color: #31415d;
    }

    .buyer-posted-details {
        flex-shrink: 0;
        border-left: 1px solid #cbd5e2;
        padding-left: 10px;
        font-size: 10px;
        line-height: 1.9;
        color: #435574;
    }

    .buyer-clock {
        font-size: 16px;
        font-weight: 700;
        vertical-align: -1px;
    }

    .buyer-reference {
        white-space: nowrap;
    }

    .buyer-product-section {
        display: flex;
        align-items: stretch;
        gap: 10px;
        padding: 9px 0;
    }

    .buyer-product-image {
        width: 90px;
        min-width: 90px;
        height: 82px;
        border-radius: 8px;
        overflow: hidden;
        background: #edf2f7;
    }

    .buyer-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .buyer-product-placeholder {
        width: 100%;
        height: 100%;
        display: grid;
        place-items: center;
        font-size: 30px;
    }

    .buyer-product-details {
        flex: 1;
        min-width: 0;
    }

    .buyer-product-details h3 {
        font-size: 15px;
        font-weight: 700;
        margin: 2px 0 3px;
        color: #172747;
    }

    .buyer-product-details > p {
        font-size: 11px;
        color: #52627c;
        margin: 0 0 8px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .buyer-product-meta {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        background: #edf3fc;
        border-radius: 8px;
        padding: 6px 2px;
    }

    .buyer-meta-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2px;
        min-width: 0;
        text-align: center;
        border-right: 1px solid #cad8eb;
    }

    .buyer-meta-item:last-child {
        border: 0;
    }

    .buyer-meta-icon {
        font-size: 16px;
        color: #405d8a;
        line-height: 1;
    }

    .buyer-meta-item strong {
        font-size: 11px;
        color: #172747;
        white-space: nowrap;
    }

    .buyer-meta-item small {
        font-size: 9px;
        color: #65748b;
    }

    .buyer-additional-section {
        background: #edf1f8;
        border-radius: 8px;
        padding: 8px 10px;
        margin-bottom: 9px;
    }

    .buyer-additional-title {
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 3px;
        color: #263956;
    }

    .buyer-additional-title span {
        font-size: 14px;
        margin-right: 5px;
    }

    .buyer-additional-section p {
        font-size: 10px;
        color: #465773;
        margin: 0;
        line-height: 1.4;
    }

    .buyer-card-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 0 1px 8px;
    }

    .buyer-privacy-note {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .buyer-shield {
        display: grid;
        place-items: center;
        width: 18px;
        height: 21px;
        flex-shrink: 0;
        background: #078c57;
        color: white;
        font-size: 13px;
        font-weight: 700;
        clip-path: polygon(50% 0, 100% 18%, 92% 72%, 50% 100%, 8% 72%, 0 18%);
    }

    .buyer-privacy-note p {
        font-size: 9px;
        color: #697b94;
        margin: 0;
        line-height: 1.4;
    }

    .buyer-reply-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background: linear-gradient(110deg, #159d69, #00875b);
        color: white;
        border: 0;
        border-radius: 30px;
        padding: 9px 13px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
    }

    .buyer-reply-button:hover {
        background: #087b52;
    }

    .buyer-arrow {
        font-size: 21px;
        line-height: 12px;
    }

    .buyer-card-footer {
        height: 30px;
        margin: 0 -12px;
        overflow: hidden;
        background: #e1f3ec;
    }

    .buyer-card-footer svg {
        display: block;
        width: 100%;
        height: 100%;
    }

    @media (max-width: 420px) {
        .buyer-card {
            padding-left: 9px;
            padding-right: 9px;
        }

        .buyer-company-details h3 {
            font-size: 13px;
        }

        .buyer-posted-details {
            font-size: 9px;
            padding-left: 7px;
        }

        .buyer-product-image {
            width: 76px;
            min-width: 76px;
            height: 78px;
        }

        .buyer-meta-item strong {
            font-size: 9px;
        }

        .buyer-reply-button {
            padding: 8px 9px;
            font-size: 10px;
        }
    }
</style>
@endpush
