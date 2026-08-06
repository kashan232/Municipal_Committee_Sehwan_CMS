<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DistrictImport;
use App\Imports\TalukaImport;
use App\Imports\UcImport;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LocationImportController extends Controller
{
    public function index()
    {
        return view('admin.locations.import');
    }

    public function store(Request $request)
    {
        $request->validate([
            'import_type' => 'required|in:district,taluka,uc',
            'file' => 'required|mimes:xlsx,csv,xls',
        ]);

        try {
            if ($request->import_type === 'district') {
                Excel::import(new DistrictImport, $request->file('file'));
                $msg = 'Districts imported successfully!';
            } elseif ($request->import_type === 'taluka') {
                Excel::import(new TalukaImport, $request->file('file'));
                $msg = 'Talukas imported successfully!';
            } elseif ($request->import_type === 'uc') {
                Excel::import(new UcImport, $request->file('file'));
                $msg = 'UCs imported successfully!';
            }
            
            return redirect()->back()->with('success', $msg);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error during import: ' . $e->getMessage());
        }
    }

    public function downloadTemplate($type)
    {
        if ($type === 'district') {
            $export = new TemplateExport(['District Name'], [['Karachi']]);
            $fileName = 'district_template.xlsx';
        } elseif ($type === 'taluka') {
            $export = new TemplateExport(['District Name', 'Taluka Name'], [['Karachi', 'Saddar']]);
            $fileName = 'taluka_template.xlsx';
        } elseif ($type === 'uc') {
            $export = new TemplateExport(['District Name', 'Taluka Name', 'UC Name'], [['Karachi', 'Saddar', 'UC 1']]);
            $fileName = 'uc_template.xlsx';
        } else {
            abort(404);
        }

        return Excel::download($export, $fileName);
    }
}

class TemplateExport implements FromArray, WithHeadings
{
    protected $headings;
    protected $data;

    public function __construct(array $headings, array $data)
    {
        $this->headings = $headings;
        $this->data = $data;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function array(): array
    {
        return $this->data;
    }
}
