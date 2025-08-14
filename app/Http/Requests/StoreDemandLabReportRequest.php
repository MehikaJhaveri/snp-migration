<?php

namespace App\Http\Requests;

use App\Models\Demand;
use App\Models\DemandAwc;
use App\Models\DemandIngredientSource;
use App\Models\DemandLabReport;
use Illuminate\Foundation\Http\FormRequest;

class StoreDemandLabReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'demand_id' => 'required|exists:demands,id',

            'type' => 'required|array',
            'type.*' => 'required|string|max:100',

            'quantity' => 'required|array',
            'quantity.*' => 'required|numeric|min:1',

            'lab_name' => 'required|array',
            'lab_name.*' => 'required|string|max:255',

            'test_report_date' => 'required|array',
            'test_report_date.*' => 'required|date',

            'status' => 'required|array',
            'status.*' => 'required|string|in:pass,fail', // Adjust values if needed

            'remarks' => 'nullable|array',
            'remarks.*' => 'nullable|string|max:1000',

            'report' => 'required|array',
            'report.*' => 'required|file|mimes:pdf,jpg,jpeg,png',
        ];
    }

    public function messages(): array
    {
        return [
            'type.*.required' => 'Type is required for each report.',
            'quantity.*.required' => 'Quantity is required.',
            'lab_name.*.required' => 'Lab name is required.',
            'test_report_date.*.required' => 'Test report date is required.',
            'status.*.in' => 'Status must be either pass or fail.',
            'report.*.mimes' => 'Each report must be a file of type: pdf, jpg, jpeg, png.',
        ];
    }
    public function withValidator($validator): void
    {
        $demand_id = $this->input('demand_id');
        $requestTypes = collect($this->input('type'))->unique()->values()->toArray();
        $quantities = $this->input('quantity');
        $checkQuantityValidation = self::checkQuantity($demand_id, $requestTypes, $quantities);


        $dbTypes = DemandIngredientSource::where('demand_id', $demand_id)
            ->pluck('type')
            ->unique()
            ->values()
            ->toArray();

        $missingTypes = array_diff($requestTypes, $dbTypes);

        $validator->after(function ($validator) use ($missingTypes, $checkQuantityValidation) {
            if (count($missingTypes)) {

                $type = implode(', ', $missingTypes) == 'thr' ? 'Take Home Ration' :  "Hot cooked meal";
                $validator->errors()->add(
                    'type',
                    'Lab report cannot be uploaded for type(s): ' . $type . ' — No ingredient data found.'
                );
            }
            if ($checkQuantityValidation) {
                $validator->errors()->add(
                    'type',
                    $checkQuantityValidation
                );
            }
        });
    }
    private function checkQuantity($id, $requestTypes, $quantities)
    {
        $sumData = totalDemandQuantity($id);
        $checkQuantity = DemandLabReport::where('demand_id', $id)
            ->selectRaw('
                SUM(CASE WHEN type = "hcm" THEN quantity ELSE 0 END) as total_hcm,
                SUM(CASE WHEN type = "thr" THEN quantity ELSE 0 END) as total_thr
            ')
            ->first();
        $sumData->total_hcm = abs($sumData->total_hcm - $checkQuantity->total_hcm);
        $sumData->total_thr = abs($sumData->total_thr - $checkQuantity->total_thr);
        $errors = [];

        foreach ($requestTypes as $index => $type) {
            $qty = (float) $quantities[$index] ?? 0;

            if ($type === 'hcm' && $qty > (float) $sumData->total_hcm) {
                return  $errors["quantity"] = "HCM quantity exceeds available demand ({$sumData->total_hcm}).";
            }

            if ($type === 'thr' && $qty > (float) $sumData->total_thr) {
                return $errors["quantity"] = "THR quantity exceeds available demand ({$sumData->total_thr}).";
            }
        }
        return false;
    }
}
