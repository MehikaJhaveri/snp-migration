<?php

namespace App\Http\Requests;

use App\Models\DemandBatch;
use App\Models\DemandDispatch;
use App\Models\DemandLabReport;
use Illuminate\Foundation\Http\FormRequest;

class GenerateBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'demand_id' => ['required', 'exists:demands,id'],

            'hcm_no_of_pkt' => ['nullable', 'array'],
            'hcm_no_of_pkt.*' => ['nullable', 'integer', 'min:1'],

            'hcm_manufctr_date' => ['nullable', 'array'],
            'hcm_manufctr_date.*' => ['nullable', 'date'],

            'hcm_expiry_date' => ['nullable', 'array'],
            'hcm_expiry_date.*' => ['nullable', 'date'],

            'thr_no_of_pkt' => ['nullable', 'array'],
            'thr_no_of_pkt.*' => ['nullable', 'integer', 'min:1'],

            'thr_manufctr_date' => ['nullable', 'array'],
            'thr_manufctr_date.*' => ['nullable', 'date'],

            'thr_expiry_date' => ['nullable', 'array'],
            'thr_expiry_date.*' => ['nullable', 'date'],

            'remark' => ['nullable', 'array'],
            'remark.*' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'demand_id.required' => 'Demand ID is required.',
            'demand_id.exists' => 'The selected demand ID is invalid.',

            'hcm_no_of_pkt.*.integer' => 'HCM number of packets must be a number.',
            'hcm_no_of_pkt.*.min' => 'HCM number of packets must be at least 1.',
            'hcm_manufctr_date.*.date' => 'HCM manufacturing date must be a valid date.',
            'hcm_expiry_date.*.date' => 'HCM expiry date must be a valid date.',

            'thr_no_of_pkt.*.integer' => 'THR number of packets must be a number.',
            'thr_no_of_pkt.*.min' => 'THR number of packets must be at least 1.',
            'thr_manufctr_date.*.date' => 'THR manufacturing date must be a valid date.',
            'thr_expiry_date.*.date' => 'THR expiry date must be a valid date.',

            'remark.*.string' => 'Remarks must be a valid string.',
            'remark.*.max' => 'Remarks may not be greater than 1000 characters.',
        ];
    }

    public function withValidator($validator): void
    {
        $demand_id = $this->input('demand_id');
        $hcm = $this->input('hcm_no_of_pkt');
        $thr = $this->input('thr_no_of_pkt');

        $checkQuantityValidation = self::checkQuantity($demand_id, $hcm, $thr);

        $validator->after(function ($validator) use ($checkQuantityValidation) {

            $today = now()->startOfDay();
            $hcmPkt = $this->input('hcm_no_of_pkt', []);
            $thrPkt = $this->input('thr_no_of_pkt', []);

            $hcmFilled = is_array($hcmPkt) && collect($hcmPkt)->filter()->isNotEmpty();
            $thrFilled = is_array($thrPkt) && collect($thrPkt)->filter()->isNotEmpty();

            if (!$hcmFilled && !$thrFilled) {
                $msg = 'At least one of HCM or THR packet data is required.';
                $validator->errors()->add('hcm_no_of_pkt', $msg);
                $validator->errors()->add('thr_no_of_pkt', $msg);
            }

            if ($hcmFilled) {
                $this->validateArrayFields($validator, 'hcm');
            }

            if ($thrFilled) {
                $this->validateArrayFields($validator, 'thr');
            }
            foreach ((array) $this->input('hcm_expiry_date') as $i => $date) {
                if (!empty($date) && \Carbon\Carbon::parse($date)->lt($today)) {
                    $validator->errors()->add("hcm_expiry_date.$i", "HCM expiry date must be in the future.");
                }
            }


            foreach ((array) $this->input('thr_expiry_date') as $i => $date) {
                if (!empty($date) && \Carbon\Carbon::parse($date)->lt($today)) {
                    $validator->errors()->add("thr_expiry_date.$i", "THR expiry date must be in the future.");
                }
            }

            if ($checkQuantityValidation) {
                $validator->errors()->add(
                    'type',
                    $checkQuantityValidation
                );
            }
        });
    }

    private function validateArrayFields($validator, $type): void
    {
        $pkt = $this->input("{$type}_no_of_pkt", []);
        $mfg = $this->input("{$type}_manufctr_date", []);
        $exp = $this->input("{$type}_expiry_date", []);


        if (!is_array($pkt) || collect($pkt)->filter()->isEmpty()) {
            $validator->errors()->add("{$type}_no_of_pkt", strtoupper($type) . ' number of packets is required.');
        }

        if (!is_array($mfg) || collect($mfg)->filter()->isEmpty()) {
            $validator->errors()->add("{$type}_manufctr_date", strtoupper($type) . ' manufacturing date is required.');
        }

        if (!is_array($exp) || collect($exp)->filter()->isEmpty()) {
            $validator->errors()->add("{$type}_expiry_date", strtoupper($type) . ' expiry date is required.');
        }
    }
    private function checkQuantity($id, $hcm, $thr)
    {

        $checkQuantity = DemandLabReport::where('demand_id', $id)->where('status', 'pass')
            ->selectRaw('
                SUM(CASE WHEN type = "hcm" THEN quantity ELSE 0 END) as total_hcm,
                SUM(CASE WHEN type = "thr" THEN quantity ELSE 0 END) as total_thr
            ')
            ->first();

        $sumData = DemandBatch::where('demand_id', $id)
            ->selectRaw('SUM(CAST(hcm_no_of_pkt AS UNSIGNED)) as total_hcm, SUM(CAST(thr_no_of_pkt AS UNSIGNED)) as total_thr')
            ->first();
        $checkQuantity->total_hcm = abs($sumData->total_hcm - $checkQuantity->total_hcm);
        $checkQuantity->total_thr = abs($sumData->total_thr - $checkQuantity->total_thr);

        $errors = [];

        foreach ($thr as $index => $type) {
            $hcm_qty = (float) @$hcm[$index] ?? 0;
            $thr_qty = (float) @$thr[$index] ?? 0;

            if ($hcm_qty && $hcm_qty > (float) $checkQuantity->total_hcm) {
                return $errors["quantity"] = "H.C.M No. of packets exceeds lab report quantity ({$checkQuantity->total_hcm}).";
            }

            if ($thr_qty && $thr_qty > (float) $checkQuantity->total_thr) {
                return $errors["quantity"] = "T.H.R No. of packets quantity exceeds lab report quantity ({$checkQuantity->total_thr}).";
            }
        }
        return false;
    }
}
