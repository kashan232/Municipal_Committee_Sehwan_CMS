<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\District;
use App\Models\Tehsil;
use Illuminate\Http\Request;

class FormController extends Controller
{

    public function complaints_extension()
    {

        $Districts = District::all();
        return view('admin.form.complaints_extension', compact('Districts'));
    }

    public function complaints_bhc()
    {

        $Districts = District::all();
        return view('admin.form.complaints_bhc', compact('Districts'));
    }

    public function getTalukas($district_id)
    {
        $talukas = Tehsil::where('district_id', $district_id)->get(['id', 'tehsil_name']);
        return response()->json($talukas);
    }

    public function store(Request $request)
    {
        $selectedProblems = $request->problem_ids; // only problem IDs
        $details = $request->problems; // array with issue/incorrect/correct

        $districtIssue = null;
        $cnicIssue = null;
        $bankIssue = null;
        $formsvnIssue = null;

        foreach ($details as $detail) {
            $jsonData = json_encode([
                'incorrect' => $detail['incorrect'],
                'correct'   => $detail['correct']
            ]);

            switch ($detail['issue']) {
                case 'District Not Match':
                    if ($detail['incorrect'] || $detail['correct']) {
                        $districtIssue = $jsonData;
                    }
                    break;
                case 'CNIC Incorrect':
                    if ($detail['incorrect'] || $detail['correct']) {
                        $cnicIssue = $jsonData;
                    }
                    break;
                case 'Bank Account Incorrect':
                    if ($detail['incorrect'] || $detail['correct']) {
                        $bankIssue = $jsonData;
                    }
                    break;
                case 'Mistakes in Form 7':
                    if ($detail['incorrect'] || $detail['correct']) {
                        $formsvnIssue = $jsonData;
                    }
                    break;
            }
        }

        Complaint::create([
            'name'           => $request->name,
            'father_name'    => $request->father_name,
            'district_id'    => $request->district_id,
            'taluka_id'      => $request->taluka_id,
            'tappa'          => $request->tappa,
            'cnic'           => $request->cnic,
            'phone'          => $request->phone,
            'problem_ids'    => json_encode($selectedProblems), // only IDs
            'district_issue' => $districtIssue,
            'cnic_issue'     => $cnicIssue,
            'bank_issue'     => $bankIssue,
            'formsvn_issue'  => $formsvnIssue,
            'status'         => 'Not Process Yet',
        ]);

        return redirect()->back()->with('success', 'Complaint stored successfully.');
    }
}
