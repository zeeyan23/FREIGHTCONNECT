
@props(['requirement'])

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
            <span>Freight<span>Connect</span></span>
            <div class="seller-brand-line"></div>
        </div>

        <div class="seller-new-enquiry">
            <span>⚑</span> New Enquiry
        </div>

    </div>

    {{-- Company Details --}}
    <div class="seller-company-section">

        <div class="seller-company-logo">
            <svg viewBox="0 0 64 64" fill="none">
                <path d="M7 55V29L22 17V55M22 55V9L40 3V55M40 55V25L56 17V55"
                    stroke="#24549A" stroke-width="3"
                    stroke-linejoin="round"/>
                <path d="M14 35H17M14 42H17M28 17H33M28 26H33M28 35H33M28 44H33"
                    stroke="#24549A" stroke-width="2"/>
            </svg>
            <span>🌐</span>
        </div>

        <div class="seller-company-details">
            <h3>{{ $requirement->company_name }}</h3>

            <p>
                <span>📍</span>
                {{ $requirement->country }}
            </p>
        </div>

        <div class="seller-enquiry-label">
            <span>⬡</span>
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
                    <span>📦</span>
                </div>
            @endif

        </div>

        <div class="seller-product-details">

            <h3>{{ $requirement->product_commodity }}</h3>

            <p>
                {{ $requirement->product_specifications ?: 'Product specifications not provided.' }}
            </p>

            <div class="seller-looking-for">
                <span>👥</span>

                <strong>Looking for:</strong>

                {{ count($lookingFor) ? implode(' / ', $lookingFor) : 'Trade Partners' }}
            </div>

        </div>

    </div>

    {{-- Quantity and Countries --}}
    <div class="seller-meta-section">

        <div class="seller-meta-item">
            <span class="seller-meta-icon">⬡</span>
            <small>Available Quantity</small>
            <strong>
                {{ number_format((float) $requirement->required_quantity, 0) }}
                {{ $requirement->unit_of_measurement }}
            </strong>
        </div>

        <div class="seller-meta-item">
            <span class="seller-meta-icon">◎</span>
            <small>Country of Origin</small>
            <strong>{{ $requirement->origin_country ?: 'N/A' }}</strong>
        </div>

        <div class="seller-meta-item">
            <span class="seller-meta-icon">⚓</span>
            <small>Country of Supply</small>
            <strong>{{ $requirement->destination_country ?: 'N/A' }}</strong>
        </div>

        <div class="seller-meta-item">
            <span class="seller-meta-icon">◎</span>
            <small>Target Market</small>
            <strong>Not specified</strong>
        </div>

    </div>

    {{-- Additional Requirements --}}
    @if($requirement->additional_requirements)

        <div class="seller-additional-section">

            <div class="seller-additional-title">
                <span>▤</span>
                Additional Requirements
            </div>

            <p>{{ $requirement->additional_requirements }}</p>

        </div>

    @endif

    {{-- Privacy and Reply --}}
    <div class="seller-card-actions">

        <div class="seller-privacy-note">
            <span>♙</span>

            <p>
                Contact details will be shared<br>
                upon mutual agreement.
            </p>
        </div>

        <button type="button"
                class="seller-reply-button"
                data-requirement-id="{{ $requirement->id }}">

            <span>●</span>
            Reply to Enquiry
            <span class="seller-arrow">›</span>

        </button>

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

@push('styles')
<style>

    .seller-card {
        width: 100%;
        background: #fff;
        border: 1px solid #dce5ef;
        border-radius: 15px;
        padding: 9px 11px 0;
        overflow: hidden;
        box-shadow: 0 3px 13px rgba(20, 48, 85, .10);
        font-family: Arial, sans-serif;
        color: #10264f;
    }

    /* Header */

    .seller-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #dce5ef;
        padding-bottom: 7px;
        margin-bottom: 7px;
    }

    .seller-brand {
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -.7px;
        color: #10234b;
    }

    .seller-brand > span > span {
        color: #008a91;
    }

    .seller-brand-line {
        height: 2px;
        width: 75px;
        background: #f49a27;
        margin-left: 46px;
        border-radius: 50%;
    }

    .seller-new-enquiry {
        display: flex;
        align-items: center;
        gap: 5px;
        background: #07976c;
        color: white;
        border-radius: 30px;
        padding: 6px 11px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* Company */

    .seller-company-section {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 0 3px 9px;
        border-bottom: 1px solid #e0e7f0;
    }

    .seller-company-logo {
        width: 76px;
        height: 45px;
        flex-shrink: 0;
        position: relative;
        background: #e3edff;
        border-radius: 9px;
        padding: 5px 17px;
    }

    .seller-company-logo svg {
        width: 100%;
        height: 100%;
    }

    .seller-company-logo > span {
        position: absolute;
        bottom: 0;
        right: 4px;
        font-size: 13px;
        background: white;
        border-radius: 50%;
    }

    .seller-company-details {
        flex: 1;
        min-width: 0;
    }

    .seller-company-details h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 4px;
        color: #10234b;
    }

    .seller-company-details p {
        margin: 0;
        font-size: 12px;
        color: #243c65;
    }

    .seller-enquiry-label {
        background: #092d68;
        color: #fff;
        border-radius: 7px;
        padding: 9px 11px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* Product */

    .seller-product-section {
        display: flex;
        gap: 11px;
        padding: 8px 0;
    }

    .seller-product-image {
        width: 115px;
        min-width: 115px;
        height: 70px;
        overflow: hidden;
        border-radius: 8px;
        background: #edf2f8;
    }

    .seller-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .seller-product-placeholder {
        display: grid;
        place-items: center;
        width: 100%;
        height: 100%;
        font-size: 28px;
    }

    .seller-product-details {
        flex: 1;
        min-width: 0;
    }

    .seller-product-details h3 {
        font-size: 16px;
        font-weight: 700;
        color: #10234b;
        margin: 2px 0 2px;
    }

    .seller-product-details > p {
        font-size: 11px;
        color: #405477;
        margin: 0 0 6px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .seller-looking-for {
        display: flex;
        align-items: center;
        gap: 5px;
        background: #eaf0fa;
        border-left: 3px solid #f39a28;
        padding: 6px 7px;
        border-radius: 5px;
        font-size: 10px;
        color: #142c59;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .seller-looking-for strong {
        flex-shrink: 0;
    }

    /* Metadata */

    .seller-meta-section {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        background: #edf3fc;
        border-radius: 7px;
        padding: 7px 2px;
        margin-bottom: 8px;
    }

    .seller-meta-item {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 2px;
        text-align: center;
        border-right: 1px solid #ccd9e9;
        min-width: 0;
    }

    .seller-meta-item:last-child {
        border-right: 0;
    }

    .seller-meta-icon {
        font-size: 16px;
        color: #183b70;
    }

    .seller-meta-item small {
        font-size: 8px;
        color: #536680;
        white-space: nowrap;
    }

    .seller-meta-item strong {
        font-size: 10px;
        color: #102b59;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    /* Additional requirements */

    .seller-additional-section {
        padding: 2px 4px 8px;
    }

    .seller-additional-title {
        font-size: 11px;
        font-weight: 700;
        color: #192f54;
        margin-bottom: 3px;
    }

    .seller-additional-title span {
        font-size: 15px;
        margin-right: 5px;
    }

    .seller-additional-section p {
        font-size: 10px;
        color: #425675;
        margin: 0;
        line-height: 1.4;
    }

    /* Actions */

    .seller-card-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        border-top: 1px solid #e4eaf1;
        padding: 7px 1px;
    }

    .seller-privacy-note {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .seller-privacy-note > span {
        font-size: 20px;
        color: #304f80;
    }

    .seller-privacy-note p {
        margin: 0;
        font-size: 9px;
        line-height: 1.4;
        color: #536783;
    }

    .seller-reply-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background: linear-gradient(110deg, #159d79, #008b69);
        border: 0;
        color: white;
        border-radius: 30px;
        padding: 9px 13px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
    }

    .seller-reply-button:hover {
        background: #08795e;
    }

    .seller-arrow {
        font-size: 21px;
        line-height: 12px;
    }

    /* Footer */

    .seller-card-footer {
        height: 31px;
        margin: 0 -11px;
        overflow: hidden;
        background: #e3f3ed;
    }

    .seller-card-footer svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    /* Mobile */

    @media(max-width: 420px) {
        .seller-company-details h3,
        .seller-product-details h3 {
            font-size: 13px;
        }

        .seller-company-logo {
            width: 59px;
            padding: 5px 11px;
        }

        .seller-enquiry-label {
            font-size: 8px;
            padding: 8px 6px;
        }

        .seller-product-image {
            width: 90px;
            min-width: 90px;
        }

        .seller-meta-item small {
            font-size: 7px;
        }

        .seller-meta-item strong {
            font-size: 8px;
        }

        .seller-reply-button {
            padding: 8px;
            font-size: 9px;
        }
    }

</style>
@endpush
