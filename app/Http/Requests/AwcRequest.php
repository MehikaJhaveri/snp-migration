<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

use Illuminate\Foundation\Http\FormRequest;

class AwcRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'district_id'     => ['required', 'exists:districts,id'],
            'block_id'        => ['required', 'exists:blocks,id'],
            'supervisor_id'   => ['required', 'exists:users,id'],
            'center_id'       => [
                'required',
                'string',
                'max:255',
                Rule::unique('awc', 'center_id')->ignore($this->route('awc')) // <-- here
            ],
            'center_name'     => ['required', 'string', 'max:255'],
            'center_address'  => ['nullable', 'string'],
            'status'          => ['required', 'in:active,inactive'],
        ];
    }

    public function messages()
    {
        return [
            'district_id.required'    => 'District is required.',
            'block_id.required'       => 'Project/CDPO is required.',
            'supervisor_id.required'  => 'Supervisor is required.',
            'center_id.required'      => 'Center ID is required.',
            'center_name.required'    => 'Center Name is required.',
            'status.required'         => 'Status is required.',
        ];
    }
}
