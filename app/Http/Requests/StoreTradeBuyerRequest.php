<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTradeBuyerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Product Requirements
            'product_commodity' => ['required', 'string', 'max:255'],
            'product_specifications' => ['nullable', 'string'],

            'looking_for' => ['required', 'array', 'min:1'],
            'looking_for.*' => [
                'string',
                'in:Seller,Exporter,Manufacturer,Distributor,Wholesaler,Other'
            ],
            'looking_for_other' => ['nullable', 'string', 'max:255'],

            'required_quantity' => ['nullable', 'numeric', 'min:0'],
            'unit_of_measurement' => ['nullable', 'string', 'max:100'],
            'country_of_origin' => ['nullable', 'string', 'max:255'],
            'country_of_supply' => ['nullable', 'string', 'max:255'],
            'additional_requirements' => ['nullable', 'string'],

            // Company Information
            'company_name' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'trader_type' => ['nullable', 'array'],
            'trader_type.*' => ['string', 'max:100'],
            'trader_type_other' => ['nullable', 'string', 'max:255'],
            'company_website' => ['nullable', 'url', 'max:255'],
            'company_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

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
            'looking_for.required' => 'Please select at least one seller or trade partner type.',
            'looking_for.min' => 'Please select at least one seller or trade partner type.',
            'information_accuracy_declaration.accepted' => 'Please confirm the information accuracy declaration.',
            'verification_authorization.accepted' => 'Please confirm the verification authorization.',
        ];
    }
}
