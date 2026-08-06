<?php

namespace App\Imports;

use App\Models\District;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipOnEmpty;

class DistrictImport implements ToModel, WithHeadingRow, SkipOnEmpty
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $name = isset($row['district_name']) ? trim($row['district_name']) : null;
        if (!$name) {
            return null;
        }

        return new District([
            'district_name' => $name,
        ]);
    }
}
