<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTradeBuyerRequest extends FormRequest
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
                    'Seller',
                    'Exporter',
                    'Manufacturer',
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

            'required_quantity' => [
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

            'country_of_origin' => ['required', 'string', 'max:255'],
            'country_of_supply' => ['required', 'string', 'max:255'],

            'preferred_incoterm' => [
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

            'contact_sharing_preference' => [
                'required',
                Rule::in(['email_only', 'full_contact']),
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

            'looking_for.required' => 'Please select at least one preferred supplier type.',
            'looking_for.min' => 'Please select at least one preferred supplier type.',
            'looking_for_other.required' => 'Please specify the other supplier type.',

            'required_quantity.required' => 'Please enter the required quantity.',
            'required_quantity.gt' => 'Required quantity must be greater than zero.',
            'required_quantity.decimal' => 'Quantity can have a maximum of 3 decimal places.',

            'unit_of_measurement.required' => 'Please select a unit of measurement.',
            'country_of_origin.required' => 'Please select the origin or loading country.',
            'country_of_supply.required' => 'Please select the destination or discharge country.',

            'valid_until.required' => 'Please select the requirement expiry date.',
            'valid_until.after_or_equal' => 'The expiry date cannot be in the past.',

            'contact_sharing_preference.required' => 'Please select your contact sharing preference.',
            'contact_sharing_preference.in' => 'Please select a valid contact sharing preference.',

            'information_accuracy_declaration.accepted' => 'Please confirm the information accuracy declaration.',
            'verification_authorization.accepted' => 'Please confirm the verification authorization.',
        ];
    }
}
