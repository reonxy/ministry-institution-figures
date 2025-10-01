<?php

namespace App\Imports;

use App\Models\Figure;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class FiguresImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new Figure([ 
            'name'             => $row['name'],
            'minis_inst_code'  => $row['minis_inst_code'],
            'position'         => $row['position'],
            'affiliation_name' => $row['affiliation_name'] ?? null,
            'path'             => $row['path'] ?? null,
            'faction_id'       => $row['faction_id'] ?? null,
            'category_id'      => $row['category_id'] ?? null,
        ]);
    }

    /**
     * Rules validasi tiap row
     */
    public function rules(): array
    {
        return [
            'name'            => 'required|string|max:255',
            'minis_inst_code' => 'required|string',
            'position'        => 'required|string|max:255',
            'path'            => ['nullable', Rule::in(['Partai Politik','Independen','Polri','TNI','Organisasi Masyarakat'])],
            'faction_id'      => 'nullable|integer|exists:factions,id',
            'category_id'     => 'nullable|integer|exists:categories,id',
        ];
    }

    public function headingRow(): int
    {
        return 1;
    }

    public function validateHeadingRow($headings)
    {
        $expected = [
            'name',
            'minis_inst_code',
            'position',
            'affiliation_name',
            'path',
            'faction_id',
            'category_id',
        ];

        foreach ($expected as $column) {
            if (!in_array($column, $headings)) {
                throw new \Exception("Kolom heading '$column' tidak ditemukan di file Excel.");
            }
        }
    }
}
