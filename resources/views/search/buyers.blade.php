@extends('layouts.app')

@section('body-class', 'freight-forwarding-page')

@section('content')

<div class="membership-form-page">

    <!-- Page Header -->
    <section class="membership-form-header">
        <div class="container">
            <div class="form-header-content">
                <span class="form-header-label">BUY / SOURCE</span>
                <h1>Submit Your Purchase Requirement</h1>
            </div>
        </div>
    </section>


    <!-- Application Form -->
     @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix these errors:</strong>

            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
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
            <form action="{{ route('trade-buyer.store') }}"
                method="POST"
                enctype="multipart/form-data" id="buyerForm">
            @csrf

                <div class="form-card">

                    <div class="form-card-header">
                        <span>01</span>
                        <div>
                            <h2>Product & Purchase Requirements</h2>
                            <p>Provide details about the product you are looking to source, including specifications, quantity, preferred trade partners, and destination.</p>
                        </div>
                    </div>

                    <div class="row g-4">

                        <!-- Product / Commodity -->
                        <div class="col-md-6">
                            <label for="product_commodity" class="form-label">
                                Product / Commodity <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="product_commodity"
                                name="product_commodity"
                                class="form-control"
                                placeholder="e.g. Rice, Steel, Cotton, Machinery"
                                required
                            >
                        </div>

                        <!-- Product Specifications -->
                        <div class="col-md-6">
                            <label for="product_specifications" class="form-label">
                                Product Specifications / Description / Grade
                            </label>

                            <textarea
                                id="product_specifications"
                                name="product_specifications"
                                class="form-control"
                                rows="3"
                                placeholder="Describe the product specifications, grade, quality, packaging, etc."
                            ></textarea>
                        </div>

                        <!-- Preferred Supplier type -->
                        <div class="col-md-12">
                            <label class="form-label">
                                Preferred Supplier type <span>*</span>
                            </label>

                            <p class="text-muted small">
                                Select the type of seller or trade partner you are looking to connect with.
                            </p>

                            <div class="option-grid">

                                <label class="choice-option">
                                    <input
                                        type="checkbox"
                                        name="looking_for[]"
                                        value="Seller"
                                    >
                                    <span>Seller</span>
                                </label>

                                <label class="choice-option">
                                    <input
                                        type="checkbox"
                                        name="looking_for[]"
                                        value="Exporter"
                                    >
                                    <span>Exporter</span>
                                </label>

                                <label class="choice-option">
                                    <input
                                        type="checkbox"
                                        name="looking_for[]"
                                        value="Manufacturer"
                                    >
                                    <span>Manufacturer</span>
                                </label>

                                <label class="choice-option">
                                    <input
                                        type="checkbox"
                                        name="looking_for[]"
                                        value="Distributor"
                                    >
                                    <span>Distributor</span>
                                </label>

                                <label class="choice-option">
                                    <input
                                        type="checkbox"
                                        name="looking_for[]"
                                        value="Wholesaler"
                                    >
                                    <span>Wholesaler</span>
                                </label>

                                <div class="other-option-wrapper">
                                    <label class="choice-option">
                                        <input
                                            type="checkbox"
                                            name="looking_for[]"
                                            value="Other"
                                            id="looking_for_other"
                                        >
                                        <span>Other</span>
                                    </label>

                                    <input
                                        type="text"
                                        class="other-specify-input"
                                        name="looking_for_other"
                                        id="looking_for_other_text"
                                        placeholder="Please specify"
                                        maxlength="255"
                                    >
                                </div>

                            </div>
                        </div>

                        <!-- Required Quantity -->
                        <div class="col-md-6">
                            <label for="required_quantity" class="form-label">
                                Required Quantity <span>*</span>
                            </label>

                            <input
                                type="number"
                                id="required_quantity"
                                name="required_quantity"
                                class="form-control"
                                placeholder="Enter required quantity"
                                min="0.01"
                                step="0.001"
                                required
                            >
                        </div>

                        <!-- Unit of Measurement -->
                        <div class="col-md-6">
                            <label for="unit_of_measurement" class="form-label">
                                Unit of Measurement <span>*</span>
                            </label>

                            <select
                                id="unit_of_measurement"
                                name="unit_of_measurement"
                                class="form-select"
                                required
                            >
                                <option value="" selected disabled>Select unit</option>
                                <option value="MT">Metric Ton (MT)</option>
                                <option value="KG">Kilogram (KG)</option>
                                <option value="Grams">Grams (G)</option>
                                <option value="Pieces">Pieces</option>
                                <option value="Litres">Litres (L)</option>
                                <option value="Units">Units</option>
                                <option value="Containers">Containers</option>
                                <option value="Boxes">Boxes</option>
                                <option value="Pallets">Pallets</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <!-- Origin Country -->
                        <div class="col-md-6">
                            <label for="country_of_origin" class="form-label">
                                Origin / Loading location (can choose one single location only)<span>*</span>
                            </label>

                            <select
                                class="form-control"
                                placeholder="Enter country"
                                name="country_of_origin"
                                id="country_of_origin"
                                required
                            >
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

                        <!-- Destination Country -->
                        <div class="col-md-6">
                            <label for="country_of_supply" class="form-label">
                                Destination / Discharge location (can choose one single location only) <span>*</span>
                            </label>

                            <select
                                class="form-control"
                                placeholder="Enter country"
                                name="country_of_supply"
                                id="country_of_supply"
                                required
                            >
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

                        <!-- Additional Requirements -->
                        <div class="col-md-12">
                            <label for="additional_requirements" class="form-label">
                                Additional Requirements / Message
                                <small class="text-muted">(Optional)</small>
                            </label>

                            <textarea
                                id="additional_requirements"
                                name="additional_requirements"
                                class="form-control"
                                rows="4"
                                placeholder="Mention any additional requirements, delivery preferences, certifications, or other important details..."
                            ></textarea>
                        </div>

                        <!-- Preferred Incoterm -->
                        <div class="col-md-6">
                            <label for="preferred_incoterm" class="form-label">
                                Preferred Incoterm
                                <small class="text-muted">(Optional)</small>
                            </label>

                            <select
                                name="preferred_incoterm"
                                id="preferred_incoterm"
                                class="form-select"
                            >
                                <option value="" selected>Select Incoterm</option>
                                <option value="EXW">EXW - Ex Works</option>
                                <option value="FCA">FCA - Free Carrier</option>
                                <option value="CPT">CPT - Carriage Paid To</option>
                                <option value="CIP">CIP - Carriage and Insurance Paid To</option>
                                <option value="DAP">DAP - Delivered at Place</option>
                                <option value="DPU">DPU - Delivered at Place Unloaded</option>
                                <option value="DDP">DDP - Delivered Duty Paid</option>
                                <option value="FAS">FAS - Free Alongside Ship</option>
                                <option value="FOB">FOB - Free on Board</option>
                                <option value="CFR">CFR - Cost and Freight</option>
                                <option value="CIF">CIF - Cost, Insurance and Freight</option>
                            </select>
                        </div>

                        <!-- Requirement Valid Until -->
                        <div class="col-md-6">
                            <label for="valid_until" class="form-label">
                                Requirement Valid Until <span>*</span>
                            </label>

                            <input
                                type="date"
                                name="valid_until"
                                id="valid_until"
                                class="form-control"
                                min="{{ now()->toDateString() }}"
                                required
                            >
                        </div>

                        <!-- Contact Sharing Preference -->
                        <div class="col-md-12">
                            <label class="form-label">
                                Contact Sharing Preference After Deal Confirmation
                                <span>*</span>
                            </label>

                            <div class="option-grid">

                                <label class="choice-option">
                                    <input
                                        type="radio"
                                        name="contact_sharing_preference"
                                        value="email_only"
                                        required
                                    >
                                    <span>Share my email address only</span>
                                </label>

                                <label class="choice-option">
                                    <input
                                        type="radio"
                                        name="contact_sharing_preference"
                                        value="full_contact"
                                        required
                                    >
                                    <span>
                                        Share my full contact details (email, phone and WhatsApp)
                                    </span>
                                </label>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-card">

                    <div class="form-card-header">
                        <span>02</span>
                        <div>
                            <h2>Company & Contact Information</h2>
                            <!-- <p>Provide your company details and contact information so we can connect you with relevant trade partners.</p> -->
                        </div>
                    </div>

                    @if($tradeMember)
                        <div class="row g-4">

                            <!-- Company Name -->
                            <div class="col-md-6">
                                <label for="company_name" class="form-label">
                                    Company Name <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="company_name"
                                    name="company_name"
                                    class="form-control"
                                    value="{{ $tradeMember?->company_name ?? '' }}"
                                    
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="company_website">
                                    Company Website
                                </label>

                                <input
                                    type="url"
                                    class="form-control"
                                    id="company_website"
                                    name="company_website"
                                    value="{{ $tradeMember?->company_website ?? '' }}"
                                >
                            </div>

                            @if ($tradeMember && $tradeMember->company_logo)
                                <div class="mb-4 company-logo-preview">
                                    <label class="form-label fw-semibold">Company Logo</label>

                                    <div>
                                        <img
                                            src="{{ route('trade-member.company-logo') }}"
                                            alt="Company Logo"
                                            style="width: 120px; height: 120px; object-fit: contain; border: 1px solid #dee2e6; border-radius: 8px; padding: 8px;"
                                        >
                                    </div>
                                </div>
                            @endif

                            <!-- Country -->
                            <div class="col-md-6">
                                <label for="country" class="form-label">
                                    Country <span>*</span>
                                </label>

                                <select
                                    class="form-control"
                                    placeholder="Enter country"
                                    name="country"
                                    id="country"
                                    required
                                >
                                    <option value="" disabled {{ !$tradeMember?->country ? 'selected' : '' }}>
                                        Select Country
                                    </option>

                                    <option value="{{ $code }}"
                                        {{ $tradeMember?->country === $code ? 'selected' : '' }}>
                                        {{ $country }}
                                    </option>
                                </select>
                            </div>

                            <!-- City -->
                            <div class="col-md-6">
                                <label for="city" class="form-label">
                                    City <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="city"
                                    name="city"
                                    class="form-control"
                                    value="{{ $tradeMember?->city ?? '' }}"
                                    required
                                >
                            </div>

                            <!-- Contact Person -->
                            <div class="col-md-6">
                                <label for="contact_person_name" class="form-label">
                                    Contact Person Name <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="contact_person_name"
                                    name="contact_person_name"
                                    class="form-control"
                                    value="{{ old('contact_person', $tradeMember?->contact_person) }}"
                                    required
                                >
                            </div>

                            <!-- Business Email -->
                            <div class="col-md-6">
                                <label for="business_email" class="form-label">
                                    Business Email <span>*</span>
                                    @if(auth('trade_member')->user()?->email_verified_at)
                                        
                                        <span class="badge text-bg-success">Verified</span>
                                    @endif
                                </label>
                                

                                <input
                                    type="email"
                                    id="business_email"
                                    name="business_email"
                                    class="form-control"
                                    value="{{ $tradeMember?->business_email ?? '' }}"
                                    required
                                >

                                <small class="text-muted">
                                    A company email address is preferred. Email verification required.
                                </small>
                            </div>

                            <!-- Phone Number -->
                            <div class="col-md-6">
                                <label for="phone_number" class="form-label">
                                    Phone Number <span>*</span>
                                </label>

                                <input
                                        type="tel"
                                        id="phone_number"
                                        name="phone_number"
                                        class="form-control"
                                        placeholder="Enter your phone number"
                                        value="{{ old('phone', $tradeMember?->phone) }}"
                                        required
                                    >

                                <input
                                    type="hidden"
                                    name="phone_full"
                                    id="phone_full"
                                    value="{{ old('phone_full', $tradeMember?->phone_full) }}"
                                >

                                <input
                                    type="hidden"
                                    name="phone_dial_code"
                                    id="phone_dial_code"
                                    value="{{ old('phone_dial_code', $tradeMember?->phone_dial_code) }}"
                                >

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
                                                    <input type="checkbox"
                                                        name="trader_type[]"
                                                        value="{{ $type }}"
                                                        checked>
                                                    <span>{{ $type }}</span>
                                                </label>
                                            @endif

                                        @endforeach

                                        @if(!empty(trim($tradeMember->business_type_other ?? '')))
                                            <div class="other-option-wrapper">
                                                <input type="text"
                                                    class="form-control"
                                                    name="trader_type_other"
                                                    value="{{ $tradeMember->business_type_other }}"
                                                    placeholder="Please specify">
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

                                <input
                                    type="text"
                                    id="company_name"
                                    name="company_name"
                                    class="form-control"
                                    placeholder="Enter your company name"
                                    
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="company_website">
                                    Company Website
                                </label>

                                <input
                                    type="url"
                                    class="form-control"
                                    id="company_website"
                                    name="company_website"
                                    placeholder="https://example.com"
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="company_logo">
                                    Company Logo
                                </label>

                                <input
                                    type="file"
                                    class="form-control"
                                    id="company_logo"
                                    name="company_logo"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >

                                <p class="text-muted small">
                                    Upload JPG, PNG or WEBP. Maximum size: 2 MB.
                                </p>
                            </div>
                            <!-- Country -->
                            <div class="col-md-6">
                                <label for="country" class="form-label">
                                    Country <span>*</span>
                                </label>

                                <select
                                    class="form-control"
                                    placeholder="Enter country"
                                    name="country"
                                    id="country"
                                    required
                                >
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

                                <input
                                    type="text"
                                    id="city"
                                    name="city"
                                    class="form-control"
                                    placeholder="Enter your city"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="contact_person_name" class="form-label">
                                    Contact Person Name <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="contact_person_name"
                                    name="contact_person_name"
                                    class="form-control"
                                    placeholder="Enter contact person's full name"
                                    required
                                >
                            </div>

                            <!-- Business Email -->
                            <div class="col-md-6">
                                <label for="business_email" class="form-label">
                                    Business Email <span>*</span>
                                </label>

                                <input
                                    type="email"
                                    id="business_email"
                                    name="business_email"
                                    class="form-control"
                                    placeholder="name@company.com"
                                    required
                                >

                                {{-- Email availability feedback --}}
                                @if(!auth('trade_member')->check())
                                    <small
                                        id="business-email-feedback"
                                        class="d-block mt-1"
                                        aria-live="polite"
                                    ></small>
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

                                <input
                                    type="tel"
                                    id="phone_number"
                                    name="phone_number"
                                    class="form-control"
                                    placeholder="Enter your phone number"
                                    required
                                >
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
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    name="trader_type[]"
                                                    id="{{ $id }}"
                                                    value="{{ $value }}"
                                                    {{ in_array($value, old('trader_type', $guestBusinessTypes ?? [])) ? 'checked' : '' }}
                                                >

                                                <label class="form-check-label" for="{{ $id }}">
                                                    {{ $value }}
                                                </label>
                                            </div>

                                            @if($value === 'Other')
                                                <input
                                                    type="text"
                                                    class="form-control mt-2 other-specify-input"
                                                    name="trader_type_other"
                                                    placeholder="Please specify"
                                                    maxlength="255"
                                                >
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
                        <input
                            type="checkbox"
                            id="information_accuracy_declaration"
                            name="information_accuracy_declaration"
                            value="1"
                            required
                        >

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
                        <input
                            type="checkbox"
                            id="verification_authorization"
                            name="verification_authorization"
                            value="1"
                            required
                        >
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

</div>

@include('components.selection-modal', [
        'id' => 'tradeMemberAccessModal',
        'label' => 'TRADE MEMBER ACCESS',
        'title' => 'Are you a FreightConnect Trade Member?',
        'description' => '',
        'options' => [
            [
                'title' => 'Yes, I am a Trade Member',
                'description' => 'Log in using your registered business email and password to continue.',
                'icon' => 'fa-solid fa-user-check',
                'url' => '#tradeMemberLogin',
            ],
            [
                'title' => 'Continue as a Guest',
                'description' => 'Proceed without logging in and provide your company and contact details.',
                'icon' => 'fa-solid fa-user-plus',
                'url' => '#guestUser',
            ],
        ],
        'showTradeLogin' => true,
    ])
    
<script>

document.addEventListener('DOMContentLoaded', function () {

    @guest('trade_member')
        setTimeout(function () {

            const modalTrigger = document.createElement('button');

            modalTrigger.type = 'button';
            modalTrigger.setAttribute('data-bs-toggle', 'modal');
            modalTrigger.setAttribute(
                'data-bs-target',
                '#tradeMemberAccessModal'
            );

            document.body.appendChild(modalTrigger);

            modalTrigger.click();

            modalTrigger.remove();

        }, 2000);


        const emailInput = document.getElementById('business_email');
        const feedback = document.getElementById('business-email-feedback');

        if (!emailInput || !feedback) {
            console.log('Email input or feedback element not found.');
            return;
        }

        let debounceTimer;
        let requestController;

        emailInput.addEventListener('input', function () {

            clearTimeout(debounceTimer);

            if (requestController) {
                requestController.abort();
            }

            emailInput.dataset.tradeMemberRegistered = 'false';

            feedback.textContent = '';
            feedback.className = 'd-block mt-2 small';

            const email = emailInput.value.trim();

            if (!email || !emailInput.checkValidity()) {
                return;
            }

            feedback.textContent = 'Checking email...';
            feedback.classList.add('text-muted');

            debounceTimer = setTimeout(async function () {

                requestController = new AbortController();

                try {

                    const response = await fetch(
                        "{{ route('guest.email.check-trade-member') }}",
                        {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({ email: email }),
                            signal: requestController.signal
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Email check failed.');
                    }

                    const result = await response.json();

                    if (emailInput.value.trim().toLowerCase() !== email.toLowerCase()) {
                        return;
                    }

                    feedback.className = 'd-block mt-2 small';

                    if (result.registered) {

                        emailInput.dataset.tradeMemberRegistered = 'true';

                        feedback.textContent =
                            'This email is already registered as a Trade Member. Please use the Trade Member login option.';

                        feedback.classList.add('text-danger');

                    } else {

                        feedback.textContent =
                            'Email is available for non-member registration.';

                        feedback.classList.add('text-success');

                    }

                } catch (error) {

                    if (error.name !== 'AbortError') {

                        console.error('Email check error:', error);

                        feedback.textContent =
                            'Unable to verify this email right now. Please try again.';

                        feedback.className = 'd-block mt-2 small text-danger';
                    }

                }

            }, 500);

        });
    @endguest

    const guestOption = document.querySelector(
        '#tradeMemberAccessModal a[href="#guestUser"]'
    );

    const modalElement = document.getElementById(
        'tradeMemberAccessModal'
    );

    const loginOption = modalElement.querySelector(
        'a[href="#tradeMemberLogin"]'
    );

    const selectionOptions = modalElement.querySelector(
        '.selection-options'
    );

    const loginPanel = modalElement.querySelector(
        '#tradeMemberLoginPanel'
    );

    const backButton = modalElement.querySelector(
        '#backToTradeMemberOptions'
    );

    const infoSection = modalElement.querySelector(
        '.selection-modal-info'
    );

    const modalDescription = modalElement.querySelector(
        '#tradeMemberAccessModalDescription'
    );

    if (guestOption) {
        guestOption.addEventListener('click', function (event) {
            event.preventDefault();

            const modalElement = document.getElementById(
                'tradeMemberAccessModal'
            );

            const closeButton = modalElement.querySelector(
                '[data-bs-dismiss="modal"]'
            );

            if (closeButton) {
                closeButton.click();
            }
        });
    }

    if (loginOption && loginPanel) {

        loginOption.addEventListener('click', function (event) {

            event.preventDefault();

            selectionOptions.classList.add('d-none');
            loginPanel.classList.remove('d-none');

            if (infoSection) {
                infoSection.classList.add('d-none');
            }

            if (modalDescription) {
                modalDescription.classList.add('d-none');
            }

        });

        
    }

    if (backButton) {

        backButton.addEventListener('click', function () {

            loginPanel.classList.add('d-none');
            selectionOptions.classList.remove('d-none');

            if (infoSection) {
                infoSection.classList.remove('d-none');
            }

            if (modalDescription) {
                modalDescription.classList.remove('d-none');
            }

        });

    }
    
    const freightForm = document.getElementById("buyerForm");
    const phoneInput = document.getElementById('phone_number');
    const phoneFullInput = document.getElementById('phone_full');
    const phoneDialCodeInput = document.getElementById('phone_dial_code');

    const savedDialCode = phoneDialCodeInput.value;
    
    const itiOptions = {
        initialCountry: "in",
        separateDialCode: true,
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@25.10.5/build/js/utils.js"
    };

    const iti = window.intlTelInput(phoneInput, itiOptions);

    if (savedDialCode) {
        const countries = window.intlTelInput.getCountryData();

        const savedCountry = countries.find(country =>
            "+" + country.dialCode === savedDialCode
        );

        if (savedCountry) {
            iti.setCountry(savedCountry.iso2);
        }
    }


    function updatePhoneFields(phoneIti, phoneInput, fullInput, dialCodeInput) {
        const countryData = phoneIti.getSelectedCountryData();
        const localNumber = phoneInput.value.replace(/\D/g, "");

        dialCodeInput.value = countryData.dialCode
            ? "+" + countryData.dialCode
            : "";

        fullInput.value = countryData.dialCode && localNumber
            ? "+" + countryData.dialCode + localNumber
            : "";
    }

    // Trader phone
    function updateBuyerPhoneFields() {
        updatePhoneFields(
            iti,
            phoneInput,
            phoneFullInput,
            phoneDialCodeInput
        );
    }

    phoneInput.addEventListener('input', updateBuyerPhoneFields);
    phoneInput.addEventListener('change', updateBuyerPhoneFields);
    phoneInput.addEventListener('countrychange', updateBuyerPhoneFields);

    // Update both phone fields before submitting the form
    freightForm.addEventListener('submit', function () {
        updateBuyerPhoneFields();
    });      

    updateBuyerPhoneFields(); 

    const verifyEmailLink = document.getElementById('buyerVerifyEmailLink');

    if (!verifyEmailLink) return;

    verifyEmailLink.addEventListener('click', function (e) {
        e.preventDefault();

        const emailInput = document.getElementById('business_email');
        const email = emailInput.value.trim();

        if (!email) {
            alert('Please enter your business email first.');
            emailInput.focus();
            return;
        }

        if (!emailInput.checkValidity()) {
            emailInput.reportValidity();
            return;
        }

        console.log('Email selected for verification:', email);

        // OTP sending functionality will go here.
    });

    

});
</script>


    
@endsection
@include('components.non-trade-member-email-verification')