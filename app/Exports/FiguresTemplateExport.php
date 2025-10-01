<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;


class FiguresTemplateExport implements WithHeadings
{
    public function headings(): array
    {
        return [
            'name',
            'minis_inst_code',
            'position',
            'path',
            'affiliation_name',
            'faction_id',
            'category_id',
        ];
    }
}
