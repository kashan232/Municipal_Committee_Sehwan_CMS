<?php

namespace App\Http\Controllers;

use App\Models\District;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    public function index()
    {
        $districts = District::orderBy('id', 'desc')->get();
        return view('admin.districts.index', compact('districts'));
    }

    public function create()
    {
        return view('admin.districts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'district_name' => 'required|string|max:255|unique:districts',
        ]);

        District::create([
            'district_name' => $request->district_name,
        ]);

        return redirect()->route('admin.districts.index')->with('success', 'District created successfully.');
    }

    public function edit($id)
    {
        $district = District::findOrFail($id);
        return view('admin.districts.edit', compact('district'));
    }

    public function update(Request $request, $id)
    {
        $district = District::findOrFail($id);
        
        $request->validate([
            'district_name' => 'required|string|max:255|unique:districts,district_name,' . $district->id,
        ]);

        $district->update([
            'district_name' => $request->district_name,
        ]);

        return redirect()->route('admin.districts.index')->with('success', 'District updated successfully.');
    }

    public function destroy($id)
    {
        $district = District::findOrFail($id);
        $district->delete();

        return redirect()->route('admin.districts.index')->with('success', 'District deleted successfully.');
    }
}
