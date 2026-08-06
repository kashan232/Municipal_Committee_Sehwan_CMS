<?php

namespace App\Imports;

use App\Models\Uc;
use App\Models\District;
use App\Models\Tehsil;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipOnEmpty;

class UcImport implements ToModel, WithHeadingRow, SkipOnEmpty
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
        $ucName = isset($row['uc_name']) ? trim($row['uc_name']) : null;

        if (!$districtName || !$talukaName || !$ucName) {
            return null;
        }

        // Find District
        $district = District::where('district_name', $districtName)->first();
        if (!$district) {
            return null;
        }

        // Find Taluka
        $taluka = Tehsil::where('district_id', $district->id)
                        ->where('tehsil_name', $talukaName)
                        ->first();
                        
        if (!$taluka) {
            return null;
        }

        return new Uc([
            'district_id' => $district->id,
            'tehsil_id'   => $taluka->id,
            'uc_name'     => $ucName,
        ]);
    }
}
