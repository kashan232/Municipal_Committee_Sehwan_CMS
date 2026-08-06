<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Tehsil;
use Illuminate\Http\Request;

class TalukaController extends Controller
{
    public function index()
    {
        $talukas = Tehsil::with('district')->orderBy('id', 'desc')->get();
        return view('admin.talukas.index', compact('talukas'));
    }

    public function create()
    {
        $districts = District::orderBy('district_name', 'asc')->get();
        return view('admin.talukas.create', compact('districts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'tehsil_name' => 'required|string|max:255',
        ]);

        Tehsil::create([
            'district_id' => $request->district_id,
            'tehsil_name' => $request->tehsil_name,
        ]);

        return redirect()->route('admin.talukas.index')->with('success', 'Taluka created successfully.');
    }

    public function edit($id)
    {
        $taluka = Tehsil::findOrFail($id);
        $districts = District::orderBy('district_name', 'asc')->get();
        return view('admin.talukas.edit', compact('taluka', 'districts'));
    }

    public function update(Request $request, $id)
    {
        $taluka = Tehsil::findOrFail($id);
        
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'tehsil_name' => 'required|string|max:255',
        ]);

        $taluka->update([
            'district_id' => $request->district_id,
            'tehsil_name' => $request->tehsil_name,
        ]);

        return redirect()->route('admin.talukas.index')->with('success', 'Taluka updated successfully.');
    }

    public function destroy($id)
    {
        $taluka = Tehsil::findOrFail($id);
        $taluka->delete();

        return redirect()->route('admin.talukas.index')->with('success', 'Taluka deleted successfully.');
    }
}
