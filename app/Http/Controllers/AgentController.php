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
            $agents = User::where('usertype', 'Agent')->get();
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
        ]);

        // Save user
        User::create([
            'name' => $request->name,
            'cellphone' => $request->cellphone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'cnic' => $request->cnic,
            'usertype' => 'Agent',
        ]);
        return redirect()->back()->with('success', 'Agent added successfully. Password has been generated.');
    }
}
