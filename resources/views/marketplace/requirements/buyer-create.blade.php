
@extends('layouts.marketplace')

@section('title', 'Submit Buyer Requirement')

@section('content')

<div class="membership-form-page marketplace-requirement-form">

    <section class="membership-form-header">
        <div class="container">
            <div class="form-header-content">
                <h1>Submit Your Purchase Requirement</h1>
                <p>Share the products you are looking to purchase with global trade partners.</p>
            </div>
        </div>
    </section>

    <section class="membership-form-section">
        <div class="container">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please correct the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                id="marketplaceBuyerForm"
                action="{{ route('marketplace.requirements.buyer.store') }}"
                method="POST"
            >
                @csrf

                {{-- Product & Purchase Requirements --}}
                <div class="form-card">

                    <div class="form-card-header">
                        <h3>Product & Purchase Requirements</h3>
                        <p>Provide details about the product and quantity you are looking to purchase.</p>
                    </div>

                    <div class="row g-4">

                        {{-- Product / Commodity --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Product / Commodity <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="product_commodity"
                                class="form-control"
                                value="{{ old('product_commodity') }}"
                                placeholder="Enter product or commodity"
                                maxlength="255"
                                required
                            >
                        </div>

                        {{-- Product Specifications --}}
                        <div class="col-md-6">
                            <label class="form-label">Product Specifications</label>
                            <textarea
                                name="product_specifications"
                                class="form-control"
                                rows="3"
                                placeholder="Enter specifications, grade, quality, packaging, etc."
                            >{{ old('product_specifications') }}</textarea>
                        </div>

                        {{-- Looking For --}}
                        <div class="col-12">
                            <label class="form-label">
                                Looking For <span class="text-danger">*</span>
                            </label>

                            <div class="d-flex flex-wrap gap-3">
                                @foreach([
                                    'Seller',
                                    'Exporter',
                                    'Manufacturer',
                                    'Distributor',
                                    'Wholesaler',
                                    'Other'
                                ] as $option)
                                    <label class="form-check">
                                        <input
                                            type="checkbox"
                                            name="looking_for[]"
                                            class="form-check-input"
                                            value="{{ $option }}"
                                            {{ in_array($option, old('looking_for', [])) ? 'checked' : '' }}
                                        >
                                        <span class="form-check-label">{{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Other Looking For --}}
                        <div class="col-md-6">
                            <label class="form-label">If Other, Please Specify</label>
                            <input
                                type="text"
                                name="looking_for_other"
                                class="form-control"
                                value="{{ old('looking_for_other') }}"
                                placeholder="Please specify"
                                maxlength="255"
                            >
                        </div>

                        {{-- Required Quantity --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Required Quantity <span class="text-danger">*</span>
                            </label>
                            <input
                                type="number"
                                name="required_quantity"
                                class="form-control"
                                value="{{ old('required_quantity') }}"
                                min="0.001"
                                step="0.001"
                                placeholder="Enter required quantity"
                                required
                            >
                        </div>

                        {{-- Unit of Measurement --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Unit of Measurement <span class="text-danger">*</span>
                            </label>
                            <select name="unit_of_measurement" class="form-select" required>
                                <option value="">Select unit</option>
                                @foreach([
                                    'MT',
                                    'KG',
                                    'Grams',
                                    'Pieces',
                                    'Litres',
                                    'Units',
                                    'Containers',
                                    'Boxes',
                                    'Pallets',
                                    'Other'
                                ] as $unit)
                                    <option
                                        value="{{ $unit }}"
                                        {{ old('unit_of_measurement') === $unit ? 'selected' : '' }}
                                    >
                                        {{ $unit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Country of Origin --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Country of Origin <span class="text-danger">*</span>
                            </label>
                            <select name="country_of_origin" class="form-select" required>
                                <option value="">Select country</option>
                                @foreach($countries as $code => $country)
                                    <option
                                        value="{{ $code }}"
                                        {{ old('country_of_origin') === $code ? 'selected' : '' }}
                                    >
                                        {{ $country }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Country of Supply --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Country of Supply <span class="text-danger">*</span>
                            </label>
                            <select name="country_of_supply" class="form-select" required>
                                <option value="">Select country</option>
                                @foreach($countries as $code => $country)
                                    <option
                                        value="{{ $code }}"
                                        {{ old('country_of_supply') === $code ? 'selected' : '' }}
                                    >
                                        {{ $country }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Preferred Incoterm --}}
                        <div class="col-md-6">
                            <label class="form-label">Preferred Incoterm</label>
                            <select name="preferred_incoterm" class="form-select">
                                <option value="">Select Incoterm</option>
                                @foreach([
                                    'EXW',
                                    'FCA',
                                    'CPT',
                                    'CIP',
                                    'DAP',
                                    'DPU',
                                    'DDP',
                                    'FAS',
                                    'FOB',
                                    'CFR',
                                    'CIF'
                                ] as $incoterm)
                                    <option
                                        value="{{ $incoterm }}"
                                        {{ old('preferred_incoterm') === $incoterm ? 'selected' : '' }}
                                    >
                                        {{ $incoterm }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Valid Until --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Requirement Valid Until <span class="text-danger">*</span>
                            </label>
                            <input
                                type="date"
                                name="valid_until"
                                class="form-control"
                                value="{{ old('valid_until') }}"
                                min="{{ now()->toDateString() }}"
                                required
                            >
                        </div>

                        {{-- Additional Requirements --}}
                        <div class="col-12">
                            <label class="form-label">Additional Requirements</label>
                            <textarea
                                name="additional_requirements"
                                class="form-control"
                                rows="4"
                                placeholder="Enter any additional information or requirements"
                            >{{ old('additional_requirements') }}</textarea>
                        </div>

                        {{-- Contact Sharing Preference --}}
                        <div class="col-12">
                            <label class="form-label">
                                Contact Sharing Preference <span class="text-danger">*</span>
                            </label>

                            <div class="d-flex flex-column gap-2">

                                <label class="form-check">
                                    <input
                                        type="radio"
                                        name="contact_sharing_preference"
                                        class="form-check-input"
                                        value="email_only"
                                        {{ old('contact_sharing_preference', 'email_only') === 'email_only' ? 'checked' : '' }}
                                        required
                                    >
                                    <span class="form-check-label">
                                        Email Only
                                    </span>
                                </label>

                                <label class="form-check">
                                    <input
                                        type="radio"
                                        name="contact_sharing_preference"
                                        class="form-check-input"
                                        value="full_contact"
                                        {{ old('contact_sharing_preference') === 'full_contact' ? 'checked' : '' }}
                                        required
                                    >
                                    <span class="form-check-label">
                                        Full Contact Details
                                    </span>
                                </label>

                            </div>
                        </div>

                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="d-flex justify-content-end gap-3 mt-4">
                    <a
                        href="{{ route('marketplace.my-requirements') }}"
                        class="btn btn-outline-secondary"
                    >
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Submit Buyer Requirement
                    </button>
                </div>

            </form>

        </div>
    </section>

</div>

@endsection



@push('styles')
<style>
    .marketplace-requirement-form {
        padding: 12px 0 35px;
        color: #243b59;
    }

    .marketplace-requirement-form .membership-form-header {
        margin-bottom: 25px;
        padding: 26px 30px;
        background: linear-gradient(120deg, #172b50, #245b91);
        border-radius: 14px;
    }

    .marketplace-requirement-form .form-header-content h1 {
        color: #fff;
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .marketplace-requirement-form .form-header-content p {
        color: rgba(255,255,255,.8);
        font-size: 14px;
        margin: 0;
    }

    .marketplace-requirement-form .form-card {
        background: #fff;
        border: 1px solid #e5ebf2;
        border-radius: 14px;
        padding: 28px;
        box-shadow: 0 5px 20px rgba(24, 48, 79, .045);
    }

    .marketplace-requirement-form .form-card-header {
        padding-bottom: 20px;
        margin-bottom: 24px;
        border-bottom: 1px solid #edf1f5;
    }

    .marketplace-requirement-form .form-card-header h3 {
        color: #172b50;
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .marketplace-requirement-form .form-card-header p {
        color: #8491a1;
        font-size: 13px;
        margin: 0;
    }

    .marketplace-requirement-form .form-label {
        display: block;
        color: #344a65;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .marketplace-requirement-form .form-control,
    .marketplace-requirement-form .form-select {
        width: 100%;
        min-height: 46px;
        padding: 11px 14px;
        color: #344a65;
        background-color: #fff;
        border: 1px solid #dce4ed;
        border-radius: 8px;
        font-size: 13px;
        box-shadow: none;
        transition: .2s ease;
    }

    .marketplace-requirement-form textarea.form-control {
        min-height: 105px;
        resize: vertical;
    }

    .marketplace-requirement-form .form-control::placeholder {
        color: #a5b0bd;
    }

    .marketplace-requirement-form .form-control:focus,
    .marketplace-requirement-form .form-select:focus {
        border-color: #3976b5;
        box-shadow: 0 0 0 3px rgba(57, 118, 181, .11);
        outline: none;
    }

    .marketplace-requirement-form .form-check {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        padding-left: 0;
        cursor: pointer;
    }

    .marketplace-requirement-form .form-check-input {
        float: none;
        width: 17px;
        height: 17px;
        margin: 0;
        border: 1px solid #cbd5e1;
        cursor: pointer;
        flex-shrink: 0;
    }

    .marketplace-requirement-form .form-check-input:checked {
        background-color: #245b91;
        border-color: #245b91;
    }

    .marketplace-requirement-form .form-check-input:focus {
        box-shadow: 0 0 0 3px rgba(36, 91, 145, .12);
    }

    .marketplace-requirement-form .form-check-label {
        color: #52647a;
        font-size: 13px;
        cursor: pointer;
    }

    .marketplace-requirement-form .alert {
        border-radius: 9px;
        font-size: 13px;
        padding: 14px 18px;
        margin-bottom: 20px;
    }

    .marketplace-requirement-form .btn {
        min-height: 43px;
        padding: 11px 22px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
    }

    .marketplace-requirement-form .btn-primary {
        background: #245b91;
        border-color: #245b91;
    }

    .marketplace-requirement-form .btn-primary:hover {
        background: #172b50;
        border-color: #172b50;
        transform: translateY(-1px);
    }

    .marketplace-requirement-form .btn-outline-secondary {
        color: #64748b;
        border-color: #d7e0e9;
    }

    .marketplace-requirement-form .btn-outline-secondary:hover {
        background: #f3f6f9;
        color: #243b59;
    }

    @media (max-width: 768px) {
        .marketplace-requirement-form .membership-form-header {
            padding: 22px 20px;
        }

        .marketplace-requirement-form .form-header-content h1 {
            font-size: 21px;
        }

        .marketplace-requirement-form .form-card {
            padding: 20px 16px;
        }

        .marketplace-requirement-form .form-card-header h3 {
            font-size: 17px;
        }

        .marketplace-requirement-form .d-flex.justify-content-end {
            flex-wrap: wrap;
        }

        .marketplace-requirement-form .d-flex.justify-content-end .btn {
            flex: 1;
        }
    }
</style>
@endpush
