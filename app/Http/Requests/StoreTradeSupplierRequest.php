<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTradeSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $lookingFor = (array) $this->input('looking_for', []);

        return [
            // Product Requirements
            'product_commodity' => ['required', 'string', 'max:255'],
            'product_specifications' => ['nullable', 'string'],

            'looking_for' => ['required', 'array', 'min:1'],
            'looking_for.*' => [
                'required',
                'string',
                'distinct',
                Rule::in([
                    'Buyer',
                    'Importer',
                    'Distributor',
                    'Wholesaler',
                    'Other',
                ]),
            ],
            'looking_for_other' => [
                Rule::requiredIf(in_array('Other', $lookingFor, true)),
                'nullable',
                'string',
                'max:255',
            ],

            'available_quantity' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,3',
            ],

            'unit_of_measurement' => [
                'required',
                'string',
                Rule::in([
                    'MT', 'KG', 'Grams', 'Pieces', 'Litres',
                    'Units', 'Containers', 'Boxes', 'Pallets', 'Other',
                ]),
            ],

            'origin_country' => ['required', 'string', 'max:255'],

            'destination_country' => [
                'nullable',
                'string',
                'max:255',
            ],

            'offered_incoterm' => [
                'nullable',
                'string',
                Rule::in([
                    'EXW', 'FCA', 'CPT', 'CIP', 'DAP', 'DPU',
                    'DDP', 'FAS', 'FOB', 'CFR', 'CIF',
                ]),
            ],

            'additional_requirements' => ['nullable', 'string'],

            'valid_until' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'minimum_order_quantity' => [
                'nullable',
                'numeric',
                'gt:0',
                'decimal:0,3',
            ],

            // Company Information
            'company_name' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'trader_type' => ['nullable', 'array'],
            'trader_type.*' => ['string', 'max:100'],
            'trader_type_other' => ['nullable', 'string', 'max:255'],
            'company_website' => ['nullable', 'url', 'max:255'],
            'company_logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // Contact Information
            'contact_person_name' => ['nullable', 'string', 'max:255'],
            'business_email' => ['required', 'email', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'phone_full' => ['nullable', 'string', 'max:50'],
            'phone_dial_code' => ['nullable', 'string', 'max:10'],

            // Declarations
            'information_accuracy_declaration' => ['required', 'accepted'],
            'verification_authorization' => ['required', 'accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_commodity.required' => 'Please enter a product or commodity.',

            'looking_for.required' => 'Please select at least one preferred buyer type.',
            'looking_for.min' => 'Please select at least one preferred buyer type.',
            'looking_for_other.required' => 'Please specify the other buyer type.',

            'available_quantity.required' => 'Please enter the available quantity.',
            'available_quantity.gt' => 'Available quantity must be greater than zero.',
            'available_quantity.decimal' => 'Quantity can have a maximum of 3 decimal places.',

            'unit_of_measurement.required' => 'Please select a unit of measurement.',
            'origin_country.required' => 'Please select the available or loading country.',

            'valid_until.required' => 'Please select the requirement expiry date.',
            'valid_until.after_or_equal' => 'The expiry date cannot be in the past.',

            'minimum_order_quantity.gt' => 'Minimum order quantity must be greater than zero when provided.',
            'minimum_order_quantity.decimal' => 'Minimum order quantity can have a maximum of 3 decimal places.',

            'information_accuracy_declaration.accepted' => 'Please confirm the information accuracy declaration.',
            'verification_authorization.accepted' => 'Please confirm the verification authorization.',
        ];
    }
}
