<?php

namespace App\Http\Controllers;

use App\Models\BHCComplain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BHCComplainFormController extends Controller
{
    public function bhc_complaints_form()
    {
        if (Auth::id()) {
            return view('agent.bhc_complaints_form');
        } else {
            // User is not authenticated, return 401 unauthorized
            abort(401);
        }
    }


    public function store(Request $request)
    {
        if (Auth::id()) {
            $Agent_id = Auth::id();

            foreach ($request->farmers as $farmerData) {
                BHCComplain::create([
                    'Agent_id'       => $Agent_id,
                    'cnic'           => $request->cnic,
                    'note'           => $request->note,
                    'name'           => $farmerData['name'] ?? null,
                    'district'       => $farmerData['district'] ?? null,
                    'tappa'          => $farmerData['tappa'] ?? null,
                    'verify_status'  => $farmerData['verify_status'] ?? null,
                    'reject_reason'  => $farmerData['reject_reason'] ?? null,
                    'field_officer'  => $farmerData['field_officer'] ?? null,
                    'agri_officer'   => $farmerData['agri_officer'] ?? null,
                    'lro'            => $farmerData['lro'] ?? null,
                ]);
            }


            return back()->with('success', 'All complaints saved successfully!');
        } else {
            return redirect()->back();
        }
    }


    public function bhc_complaints()
    {
        if (!Auth::check()) {
            abort(401); // Unauthorized
        }

        $user = Auth::user();
        if ($user->usertype === 'admin') {
            // Admin sees all complaints
            $complaints = BhcComplain::whereNull('deleted_at')->latest()->get();
        } elseif ($user->usertype === 'Agent') {
            // Agent sees only their own complaints
            $complaints = BhcComplain::where('Agent_id', $user->id)
                ->whereNull('deleted_at')
                ->latest()
                ->get();
        } elseif ($user->usertype === 'DD') {
            // Deputy Director sees complaints of their assigned district only
            $complaints = BhcComplain::where('district', $user->district)
                ->whereNull('deleted_at')
                ->latest()
                ->get();
        } else {
            // Any other user type not allowed
            abort(403, 'Unauthorized access');
        }

        return view('agent.bhc_complaints', compact('complaints'));
    }

    public function takeAction(Request $request, $id)
    {
        $request->validate([
            'complain_status' => 'required',
            'complain_note' => 'required',
        ]);

        $complaint = BhcComplain::findOrFail($id);
        $complaint->complain_status = $request->complain_status;
        $complaint->complain_note = $request->complain_note;
        $complaint->save();

        return redirect()->back()->with('success', 'Complaint updated successfully.');
    }
}
