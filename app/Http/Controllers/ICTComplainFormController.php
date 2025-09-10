<?php

namespace App\Http\Controllers;

use App\Models\ExtensionComplaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ICTComplainFormController extends Controller
{
    public function Ict_complaints_form()
    {
        if (Auth::id()) {
            return view('agent.ict_complaints_form');
        } else {
            // User is not authenticated, return 401 unauthorized
            abort(401);
        }
    }

    public function store(Request $request)
    {
        if (Auth::id()) {
            $Agent_id = Auth::id();

            $request->validate([
                'complainant_name' => 'required',
                'contact_info'     => 'required',
                'district'         => 'required',
                'tehsil'           => 'required',
                'village'          => 'required',
                'complaint_type'   => 'required',
                'description'      => 'nullable',
                'comments'         => 'nullable',
                'officer_name'     => 'required',
            ]);

            ExtensionComplaint::create([
                'Agent_id'         => $Agent_id,
                'complainant_name' => $request->complainant_name,
                'contact_info'     => $request->contact_info,
                'district'         => $request->district,
                'tehsil'           => $request->tehsil,
                'village'          => $request->village,
                'complaint_type'   => $request->complaint_type,
                'description'      => $request->description,
                'comments'         => $request->comments,
                'officer_name'     => $request->officer_name,
            ]);

            return back()->with('success', 'Complaint submitted successfully!');
        } else {
            return redirect()->back();
        }
    }


    public function extension_complaints()
    {
        if (!Auth::check()) {
            abort(401); // Unauthorized
        }

        $user = Auth::user();

        if ($user->usertype === 'admin') {
            // Admin sees all extension complaints
            $complaints = ExtensionComplaint::whereNull('deleted_at')->latest()->get();
        }elseif ($user->usertype === 'Director_General') {
            // Admin sees all complaints
            $complaints = ExtensionComplaint::whereNull('deleted_at')->latest()->get();
        } elseif ($user->usertype === 'Agent') {
            // Agent sees only their own extension complaints
            $complaints = ExtensionComplaint::where('Agent_id', $user->id)
                ->whereNull('deleted_at')
                ->latest()
                ->get();
        } elseif ($user->usertype === 'DD') {
            // Deputy Director sees complaints for their assigned district
            $complaints = ExtensionComplaint::where('district', $user->district)
                ->whereNull('deleted_at')
                ->latest()
                ->get();
        } else {
            // Any other user type not allowed
            abort(403, 'Unauthorized access');
        }

        return view('agent.extension_complaints', compact('complaints'));
    }

    public function updateStatus(Request $request, $id)
    {
        $complaint = ExtensionComplaint::findOrFail($id);
        $complaint->complain_status = $request->complain_status;
        $complaint->complain_note = $request->complain_note;
        $complaint->save();

        return redirect()->back()->with('success', 'Complaint status updated successfully.');
    }
}
