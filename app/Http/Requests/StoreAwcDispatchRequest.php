<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAwcDispatchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {

        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'demand_id'       => 'required|exists:demands,id',
            'sub_lot_id'      => 'required|array|min:1',
            'sub_lot_id.*'    => 'required|exists:cdpo_to_awc_dispatches,id',

            'beneficery_id'   => 'required|array|min:1',
            'beneficery_id.*' => 'required|exists:beneficery_masters,id',

            'hcm_numbers'      => 'nullable|numeric|min:0|required_without:thr_number',
            'thr_numbers'      => 'nullable|numeric|min:0|required_without:hcm_number',
        ];
    }


    public function messages(): array
    {
        return [
            'demand_id.required' => 'Demand ID is required.',
            'demand_id.exists'   => 'Selected demand does not exist.',

            'sub_lot_id.required'   => 'At least one Sub Lot must be selected.',
            'sub_lot_id.*.required' => 'Each Sub Lot selection is required.',
            'sub_lot_id.*.exists'   => 'Selected Sub Lot does not exist.',

            'beneficery_id.required'   => 'At least one beneficiary must be selected.',
            'beneficery_id.*.required' => 'Each beneficiary selection is required.',
            'beneficery_id.*.exists'   => 'Selected beneficiary does not exist.',

            'hcm_number.required_without' => 'Please enter either HCM or THR packet count.',
            'thr_number.required_without' => 'Please enter either HCM or THR packet count.',
            'hcm_number.numeric'          => 'HCM must be a number.',
            'thr_number.numeric'          => 'THR must be a number.',
            'hcm_number.min'              => 'HCM must be at least 0.',
            'thr_number.min'              => 'THR must be at least 0.',
        ];
    }
}
