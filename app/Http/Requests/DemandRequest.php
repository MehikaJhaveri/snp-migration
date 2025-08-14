<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DemandRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {

        return [
            'from_date'            => ['required', 'date'],
            'to_date'              => ['required', 'date', 'after_or_equal:from_date'],

            'fci_id'               => ['required'], // Adjust table name if needed

            'quantity'             => ['required', 'numeric'],
            'quantity_unit'        => ['required'],

            'supplier_id'          => ['required'],


            'fci_docs'             => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png'],
            'supplier_docs'        => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png'],

            'selected_districts'   => ['required', 'array'],
            'selected_districts.*' => ['exists:districts,id'],

            'CDPO'                 => ['required', 'array'],
            'CDPO.*'               => ['exists:blocks,id'], // Adjust if block table is named differently

            'supervisor_id'        => ['required', 'array'],
            'supervisor_id.*'      => ['exists:users,id'],

            // 'awc_ids'              => ['required', 'array'],
            // 'awc_ids.*'            => ['exists:awc,id'],

            // 'hcm_numbers'          => ['required', 'array'],
            // 'hcm_numbers.*'        => ['nullable', 'numeric'],

            // 'hcm_units'            => ['required', 'array'],
            // 'hcm_units.*'          => ['nullable', 'string'],

            // 'thr_numbers'          => ['required', 'array'],
            // 'thr_numbers.*'        => ['nullable', 'numeric'],

            // 'thr_units'            => ['required', 'array'],
            // 'thr_units.*'          => ['nullable', 'string'],
        ];
    }

    public function messages()
    {
        return [
            'from_date.required'            => 'From date is required.',
            'to_date.required'              => 'To date is required.',
            'to_date.after_or_equal'        => 'To date must be after or equal to from date.',

            'fci_id.required'               => 'Please select an FCI Godown.',
            'fci_id.exists'                 => 'Invalid FCI Godown selected.',

            'quantity.required'            => 'Quantity is required.',
            'quantity.numeric'             => 'Quantity must be a number.',
            'quantity_unit.required'       => 'Please select a quantity unit.',
            'quantity_unit.in'             => 'Invalid unit selected.',

            'supplier_id.required'         => 'Please select at least one supplier.',
            'supplier_id.*.exists'         => 'One or more selected suppliers are invalid.',

            'fci_docs.mimes'               => 'FCI document must be a file of type: pdf, jpg, jpeg, png.',
            'supplier_docs.mimes'          => 'Supplier document must be a file of type: pdf, jpg, jpeg, png.',

            'selected_districts.required'   => 'Please select at least one district.',
            'selected_districts.*.exists'   => 'Invalid district selected.',

            'CDPO.required'                 => 'Please select at least one CDPO.',
            'CDPO.*.exists'                 => 'Invalid CDPO selected.',

            'supervisor_id.required'        => 'Please select at least one Supervisor.',
            'supervisor_id.*.exists'        => 'Invalid Supervisor selected.',

            'awc_ids.required'              => 'Please select at least one AWC.',
            'awc_ids.*.exists'              => 'Invalid AWC selected.',

            'hcm_numbers.required'          => 'HCM values are required.',
            'hcm_numbers.*.numeric'         => 'HCM value must be a number.',

            'hcm_units.required'            => 'HCM units are required.',

            'thr_numbers.required'          => 'THR values are required.',
            'thr_numbers.*.numeric'         => 'THR value must be a number.',

            'thr_units.required'            => 'THR units are required.',
        ];
    }
}
