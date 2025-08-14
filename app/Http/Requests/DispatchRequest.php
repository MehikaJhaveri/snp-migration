<?php

namespace App\Http\Requests;

use App\Models\DemandBatch;
use App\Models\DemandDispatch;
use Illuminate\Foundation\Http\FormRequest;

class DispatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'demand_id' => ['required', 'exists:demands,id'],

            'batch_no' => ['required', 'array'],
            'batch_no.*' => ['required', 'exists:demand_batch,id'],

            'block_id' => ['required', 'array'],
            'block_id.*' => ['required', 'exists:blocks,id'],

            'hcm_no_of_pkt' => ['nullable', 'array'],
            'hcm_no_of_pkt.*' => ['nullable', 'integer', 'min:1'],

            'thr_no_of_pkt' => ['nullable', 'array'],
            'thr_no_of_pkt.*' => ['nullable', 'integer', 'min:1'],

            'remark' => ['nullable', 'array'],
            'remark.*' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'demand_id.exists' => 'The selected demand ID is invalid.',
            'batch_no.*.required' => 'Batch No. is required for each row.',
            'batch_no.*.exists' => 'Invalid Batch selected.',
            'block_id.*.exists' => 'Invalid CDPO selected.',
            'hcm_no_of_pkt.*.required' => 'HCM packets are required.',
            'hcm_no_of_pkt.*.integer' => 'HCM packets must be a number.',
            'thr_no_of_pkt.*.required' => 'THR packets are required.',
            'thr_no_of_pkt.*.integer' => 'THR packets must be a number.',
            'remark.*.max' => 'Remark must not exceed 1000 characters.',
        ];
    }
    public function withValidator($validator): void
    {
        $demand_id = $this->input('demand_id');
        $hcm = $this->input('hcm_no_of_pkt');
        $thr = $this->input('thr_no_of_pkt');
        $batch_no = $this->input('batch_no');
        $blockIds = $this->input('block_id', []);
        $checkQuantityValidation = self::checkQuantity($demand_id, $batch_no, $hcm, $thr);
        $checkBlock = self::checkBolckId($demand_id, $blockIds);
        $validator->after(function ($validator) use ($checkQuantityValidation, $checkBlock) {
            $hcm = $this->input('hcm_no_of_pkt', []);
            $thr = $this->input('thr_no_of_pkt', []);




            $rows = max(count($hcm), count($thr));

            for ($i = 0; $i < $rows; $i++) {
                $hcmVal = $hcm[$i] ?? null;
                $thrVal = $thr[$i] ?? null;

                if (empty($hcmVal) && empty($thrVal)) {
                    $validator->errors()->add("hcm_no_of_pkt.$i", 'At least one of HCM or THR packet quantity is required.');
                    $validator->errors()->add("thr_no_of_pkt.$i", 'At least one of HCM or THR packet quantity is required.');
                }
            }
            if ($checkQuantityValidation) {
                $validator->errors()->add(
                    'type',
                    $checkQuantityValidation
                );
            }
            if ($checkBlock) {
                $validator->errors()->add(
                    'type',
                    $checkBlock
                );
            }
        });
    }
    private function checkQuantity($id, $batch_no, $hcm, $thr)
    {
        // 1. Batch-wise original available quantity
        $batchQuantities = DemandBatch::whereIn('id', $batch_no)
            ->where('demand_id', $id)
            ->get(['id', 'hcm_no_of_pkt', 'thr_no_of_pkt'])
            ->keyBy('id');

        // 2. Batch-wise already dispatched quantity
        $dispatched = DemandDispatch::where('demand_id', $id)
            ->whereIn('batch_id', $batch_no)
            ->get();

        // 3. Group dispatched quantities by batch
        $dispatchedByBatch = [];

        foreach ($dispatched as $d) {
            $batchId = $d->batch_id;
            $dispatchedByBatch[$batchId]['hcm'] =
                isset($dispatchedByBatch[$batchId]['hcm']) ? $dispatchedByBatch[$batchId]['hcm'] + (int)$d->hcm_no_of_pkt : (int)$d->hcm_no_of_pkt;
            $dispatchedByBatch[$batchId]['thr'] =
                isset($dispatchedByBatch[$batchId]['thr']) ? $dispatchedByBatch[$batchId]['thr'] + (int)$d->thr_no_of_pkt : (int)$d->thr_no_of_pkt;
        }

        $errors = [];

        foreach ($batch_no as $index => $batchId) {
            $hcm_qty = (float) ($hcm[$index] ?? 0);
            $thr_qty = (float) ($thr[$index] ?? 0);

            $batch = $batchQuantities[$batchId] ?? null;
            if (!$batch) continue;

            $original_hcm = (float) $batch->hcm_no_of_pkt;
            $original_thr = (float) $batch->thr_no_of_pkt;

            $used_hcm = $dispatchedByBatch[$batchId]['hcm'] ?? 0;
            $used_thr = $dispatchedByBatch[$batchId]['thr'] ?? 0;

            $available_hcm = $original_hcm - $used_hcm;
            $available_thr = $original_thr - $used_thr;

            if ($hcm_qty && $hcm_qty > $available_hcm) {
                return "HCM packets exceed remaining batch quantity ({$available_hcm}) for batch #{$batchId}.";
            }

            if ($thr_qty && $thr_qty > $available_thr) {
                return "THR packets exceed remaining batch quantity ({$available_thr}) for batch #{$batchId}.";
            }
        }

        return false;
    }


    private function checkBolckId($demandId, $blockIds)
    {
        $existingBlocks = DemandDispatch::where('demand_id', $demandId)
            ->pluck('block_id')
            ->toArray();

        foreach ($blockIds as $blockId) {
            if (in_array($blockId, $existingBlocks)) {
                return "This block (CDPO) is already dispatched for this demand.";
            }
        }

        if (count($blockIds) !== count(array_unique($blockIds))) {
            return 'Only one unique block (CDPO) is allowed per dispatch.';
        }
        return false;
    }
}
