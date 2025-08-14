<?php

namespace App\Http\Requests;

use App\Models\CdpoAcceptance;
use App\Models\CdpoToAwcDispatch;
use App\Models\DemandDispatch;
use Illuminate\Foundation\Http\FormRequest;

class CdpoToAwcDispatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'demand_id'     => 'required|exists:demands,id',
            'lot_no'        => 'required|array',
            'lot_no.*'      => 'required|integer|exists:demand_dispatch,id',
            'batch_no'      => 'required|array',
            'batch_no.*'    => 'required|integer|exists:demand_batch,id',
            'block_id'      => 'required|array',
            'block_id.*'    => 'required|integer|exists:blocks,id',
            'awc_ids'       => 'required|array',
            'awc_ids.*'     => 'required|integer|exists:awc,id',
            'hcm_numbers'   => 'nullable|array',
            'hcm_numbers.*' => 'nullable|integer|min:1',
            'thr_numbers'   => 'nullable|array',
            'thr_numbers.*' => 'nullable|integer|min:1',
            'remark'        => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'demand_id.required' => 'Demand ID is required.',
            'demand_id.exists' => 'Invalid demand ID.',
            'lot_no.*.required' => 'Lot is required.',
            'batch_no.*.required' => 'Batch is required.',
            'awc_ids.*.required' => 'AWC is required.',
            'hcm_numbers.*.required' => 'HCM number is required.',
            'thr_numbers.*.required' => 'THR number is required.',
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
        $dispatches = $this->input('lot_no', []);
        $thrNumbers = $this->input('thr_numbers', []);
        $hcmNumbers = $this->input('hcm_numbers', []);

        $lotWiseSum = []; // To store sum of quantities per lot_id

        foreach ($dispatches as $index => $lotId) {
            if (!$lotId) continue;

            $thr = (int) ($thrNumbers[$index] ?? 0);
            $hcm = (int) ($hcmNumbers[$index] ?? 0);

            if (!isset($lotWiseSum[$lotId])) {
                $lotWiseSum[$lotId] = ['thr' => 0, 'hcm' => 0];
            }

            $lotWiseSum[$lotId]['thr'] += $thr;
            $lotWiseSum[$lotId]['hcm'] += $hcm;
        }

        // Now validate per unique lot
        foreach ($lotWiseSum as $lotId => $quantities) {
            $accept = CdpoAcceptance::where('lot_id', $lotId)->first();

            if (!$accept) {
                return "No acceptance found for Lot ID $lotId.";
            }

            $alreadyDispatched = CdpoToAwcDispatch::where('lot_id', $lotId)
                ->selectRaw('SUM(recieved_thr) as total_thr, SUM(recieved_hcm) as total_hcm')
                ->first();

            $alreadyThr = (int) ($alreadyDispatched->total_thr ?? 0);
            $alreadyHcm = (int) ($alreadyDispatched->total_hcm ?? 0);

            $availableThr = abs(($accept->recieved_thr ?? 0) - $alreadyHcm);
            $availableHcm =  abs(($accept->recieved_hcm ?? 0) - $alreadyHcm);

            $finalThr = $quantities['thr'];
            $finalHcm = $quantities['hcm'];


            if ($finalThr > $availableThr) {
                return "THR packets for Lot ID {$lotId} exceed the allowed quantity ({$availableThr}).";
            }

            if ($finalHcm > $availableHcm) {
                return  "HCM packets for Lot ID {$lotId} exceed the allowed quantity ({$availableHcm}).";
            }
        }

        return null; // All validations passed
    }
}
