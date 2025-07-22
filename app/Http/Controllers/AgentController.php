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

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'cellphone' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'cnic' => 'required|unique:users,cnic,' . $id,
            'usertype' => 'required',
        ]);

        $user = User::findOrFail($id);

        $user->name = $request->name;
        $user->cellphone = $request->cellphone;
        $user->email = $request->email;
        $user->cnic = $request->cnic;
        $user->usertype = $request->usertype;
        $user->district = $request->usertype === 'DD' ? $request->district : null;

        // Password update (only if filled)
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'User updated successfully.');
    }
}
