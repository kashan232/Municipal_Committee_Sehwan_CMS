<?php

namespace App\Imports;

use App\Models\Tehsil;
use App\Models\District;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipOnEmpty;

class TalukaImport implements ToModel, WithHeadingRow, SkipOnEmpty
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $districtName = isset($row['district_name']) ? trim($row['district_name']) : null;
        $talukaName = isset($row['taluka_name']) ? trim($row['taluka_name']) : null;

        if (!$districtName || !$talukaName) {
            return null;
        }

        // Find District
        $district = District::where('district_name', $districtName)->first();

        if (!$district) {
            // Option 1: Skip if district not found
            return null;
        }

        return new Tehsil([
            'district_id' => $district->id,
            'tehsil_name' => $talukaName,
        ]);
    }
}
