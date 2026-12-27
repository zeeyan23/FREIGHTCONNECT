<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMarketplaceBuyerRequirementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('marketplace')->check();
    }

    public function rules(): array
    {
        $lookingFor = (array) $this->input('looking_for', []);

        return [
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
        ];
    }
}
