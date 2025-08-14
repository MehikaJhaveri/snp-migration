<?php

namespace App\Http\Requests;

use App\Models\CdpoToAwcDispatch;
use App\Models\DemandDispatch;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;


class StoreAwcAcceptanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'demand_id'     => 'required|exists:demands,id',

            'hcm_numbers'   => 'nullable|array',
            'hcm_numbers.*' => ['nullable', 'integer', 'min:1'],

            'thr_numbers'   => 'nullable|array',
            'thr_numbers.*' => ['nullable', 'integer', 'min:1'],

            'remark'        => 'nullable|array',

            'dispatches'              => 'required|array',
            'dispatches.*.batch_id'   => 'required|exists:demand_batch,id',
            'dispatches.*.lot_id'     => 'required|exists:demand_dispatch,id',
            'dispatches.*.sub_lot_id'     => 'required|exists:cdpo_to_awc_dispatches,id',
            'dispatches.*.block_id' => 'required|exists:blocks,id',
            'dispatches.*.awc_ids' => 'required|exists:blocks,id',
        ];
    }

    public function messages(): array
    {
        return [
            'demand_id.required' => 'Demand ID is required.',
            'demand_id.exists' => 'The selected demand ID is invalid.',

            'hcm_numbers.required' => 'HCM packets array is required.',
            'hcm_numbers.*.required' => 'Each HCM packet quantity is required.',
            'hcm_numbers.*.integer' => 'Each HCM packet quantity must be a number.',
            'hcm_numbers.*.min' => 'HCM packet quantity must be at least 1.',

            'thr_numbers.required' => 'THR packets array is required.',
            'thr_numbers.*.required' => 'Each THR packet quantity is required.',
            'thr_numbers.*.integer' => 'Each THR packet quantity must be a number.',
            'thr_numbers.*.min' => 'THR packet quantity must be at least 1.',
            'awc_ids.*.required' => 'AWC is required.',
            'dispatches.required' => 'Dispatch data is required.',
            'dispatches.*.batch_id.required' => 'Batch ID is required for each dispatch.',
            'dispatches.*.batch_id.exists' => 'The selected batch ID is invalid.',
            'dispatches.*.lot_id.required' => 'Lot ID is required for each dispatch.',
            'dispatches.*.lot_id.exists' => 'The selected lot ID is invalid.',
            'dispatches.*.awc_ids.exists' => 'The selected AWC Ids is invalid.',
        ];
    }
    public function withValidator($validator)
    {


        $hcm = $this->input('hcm_numbers');
        $thr = $this->input('thr_numbers');

        $checkQuantityValidation = self::checkQuantity();
        $validator->after(function ($validator) use ($hcm, $thr, $checkQuantityValidation) {


            $hasHcm = is_array($hcm) && collect($hcm)->filter()->count() > 0;
            $hasThr = is_array($thr) && collect($thr)->filter()->count() > 0;

            if (!$hasHcm && !$hasThr) {
                $validator->errors()->add('hcm_or_thr_required', 'At least one of HCM or THR packets must be provided.');
            }
            if ($checkQuantityValidation) {
                $validator->errors()->add(
                    'type',
                    $checkQuantityValidation
                );
            }
        });
    }
    private function checkQuantity()
    {
        $dispatches = $this->input('dispatches', []);
        $thrNumbers = $this->input('thr_numbers', []);
        $hcmNumbers = $this->input('hcm_numbers', []);

        foreach ($dispatches as $index => $dispatch) {
            $lotId = $dispatch['sub_lot_id'] ?? null;

            if ($lotId) {
                $dispatchRecord = CdpoToAwcDispatch::find($lotId);

                if (!$dispatchRecord) continue;

                $enteredThr = (int) ($thrNumbers[$index] ?? 0);
                $dispatchRecord->recieved_thr = $dispatchRecord->recieved_thr ?? 0;

                if ($enteredThr > $dispatchRecord->recieved_thr) {
                    return "THR packets for sub lot no. {$lotId} exceed the allowed quantity ({$dispatchRecord->recieved_thr}).";
                }

                $enteredHcm = (int) ($hcmNumbers[$index] ?? 0);
                $dispatchRecord->recieved_hcm = $dispatchRecord->recieved_hcm ?? 0;

                if ($enteredHcm > $dispatchRecord->recieved_hcm) {
                    return  "HCM packets for sub lot no. {$lotId} exceed the allowed quantity ({$dispatchRecord->recieved_hcm}).";
                }
            }
        }
    }
}
