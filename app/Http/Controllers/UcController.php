<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Tehsil;
use App\Models\Uc;
use Illuminate\Http\Request;

class UcController extends Controller
{
    public function index()
    {
        $ucs = Uc::with(['district', 'tehsil'])->orderBy('id', 'desc')->get();
        return view('admin.ucs.index', compact('ucs'));
    }

    public function create()
    {
        $districts = District::orderBy('district_name', 'asc')->get();
        return view('admin.ucs.create', compact('districts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'tehsil_id'   => 'required|exists:tehsils,id',
            'uc_name'     => 'required|string|max:255',
        ]);

        Uc::create([
            'district_id' => $request->district_id,
            'tehsil_id'   => $request->tehsil_id,
            'uc_name'     => $request->uc_name,
        ]);

        return redirect()->route('admin.ucs.index')->with('success', 'UC created successfully.');
    }

    public function edit($id)
    {
        $uc = Uc::findOrFail($id);
        $districts = District::orderBy('district_name', 'asc')->get();
        $talukas = Tehsil::where('district_id', $uc->district_id)->orderBy('tehsil_name', 'asc')->get();
        return view('admin.ucs.edit', compact('uc', 'districts', 'talukas'));
    }

    public function update(Request $request, $id)
    {
        $uc = Uc::findOrFail($id);
        
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'tehsil_id'   => 'required|exists:tehsils,id',
            'uc_name'     => 'required|string|max:255',
        ]);

        $uc->update([
            'district_id' => $request->district_id,
            'tehsil_id'   => $request->tehsil_id,
            'uc_name'     => $request->uc_name,
        ]);

        return redirect()->route('admin.ucs.index')->with('success', 'UC updated successfully.');
    }

    public function destroy($id)
    {
        $uc = Uc::findOrFail($id);
        $uc->delete();

        return redirect()->route('admin.ucs.index')->with('success', 'UC deleted successfully.');
    }
}
