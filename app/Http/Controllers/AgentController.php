<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{

    public function agents()
    {
        if (Auth::check()) {
            $agents = User::whereIn('usertype', ['Agent', 'DD'])->get();
            return view('admin.agents', compact('agents'));
        } else {
            abort(401);
        }
    }



    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'cellphone' => 'required',
            'email' => 'required|email|unique:users,email',
            'cnic' => 'required|unique:users,cnic',
            'password' => 'required|min:8',
            'usertype' => 'required',
        ]);

        $usertype = $request->input('usertype');
        $district = ($usertype === 'DD') ? $request->input('district') : null;

        User::create([
            'name' => $request->name,
            'cellphone' => $request->cellphone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'cnic' => $request->cnic,
            'usertype' => $usertype,
            'district' => $district,
        ]);

        return redirect()->back()->with('success', 'User added successfully.');
    }
}
