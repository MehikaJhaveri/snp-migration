<?php

namespace App\Exports;

use App\Models\Demand;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DemandExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Demand::with('supplier', 'fci', 'supervisor', 'demandBlock.block', 'demandDistrict.district')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Demand ID',
            'FCI',
            'Request Date',
            'Supplier Name',
            'DSWO',
            'CDPO',
            'Supervisor',
            'Status',
        ];
    }

    public function map($demand): array
    {
        $blockNames = $demand->demandBlock->pluck('block.block_name')->filter()->toArray();
        $districtNames = $demand->demandDistrict->pluck('district.district_name')->filter()->toArray();
        $supervisorNames = collect($demand->supervisor)->pluck('name')->filter()->toArray();

        return [
            $demand->id,
            $demand->demand_id,
            $demand->fci->name ?? '',   // Adjust according to your FCI model field
            $demand->request_date ?? '',
            $demand->supplier->name ?? '',
            $demand->dswo ?? '',
            $demand->cdpo ?? '',
            implode(', ', $supervisorNames),
            $demand->status ?? '',
        ];
    }
}
