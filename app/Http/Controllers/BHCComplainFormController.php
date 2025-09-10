<?php

namespace App\Http\Controllers;

use App\Models\BHCComplain;
use App\Models\RegistrationInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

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
                    'note'           => $request->note, // selected ya custom note
                    'complain_status' => $request->complain_status, // new field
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

        if ($user->usertype === 'admin' || $user->usertype === 'Director_General') {
            // Admin & DG see all complaints
            $complaints = BhcComplain::whereNull('deleted_at')->latest()->get();
        } elseif ($user->usertype === 'Agent') {
            // Agent sees only their own complaints
            $complaints = BhcComplain::where('Agent_id', $user->id)
                ->whereNull('deleted_at')
                ->orderBy('id', 'desc')
                ->get();
        } elseif ($user->usertype === 'DD') {
            // Deputy Director sees complaints of their assigned district
            $complaints = BhcComplain::where('district', $user->district)
                ->whereNull('deleted_at')
                ->latest()
                ->get();
        } else {
            abort(403, 'Unauthorized access');
        }

        // ✅ Add working days calculation
        $complaints = $complaints->map(function ($complaint) {
            $created = Carbon::parse($complaint->created_at);
            $today   = Carbon::now();

            $period = CarbonPeriod::create($created, $today);
            $workingDays = 0;

            foreach ($period as $date) {
                if (!$date->isWeekend()) {
                    $workingDays++;
                }
            }

            // Store new property "days_aging"
            $complaint->days_aging = max(0, $workingDays - 1);

            return $complaint;
        });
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

    public function bhcregistrationinquirystore(Request $request)
    {
        $request->validate([
            'contact_number' => 'required',
            'district'     => 'required',
            'name'   => 'nullable',
        ]);
        $Agent_id = Auth::id();

        RegistrationInquiry::create([
            'Agent_id'       => $Agent_id,
            'contact_number' => $request->contact_number,
            'district'     => $request->district,
            'name'   => $request->name,
        ]);

        return back()->with('success', 'Registration Inquiry submitted successfully!');
    }

    public function bhc_registration_inquiry()
    {
        if (!Auth::check()) {
            abort(401); // Unauthorized
        }

        $user = Auth::user();
        if ($user->usertype === 'admin') {
            $registration_quires = RegistrationInquiry::whereNull('deleted_at')->latest()->get();
        } elseif ($user->usertype === 'Director_General') {
            $registration_quires = RegistrationInquiry::whereNull('deleted_at')->latest()->get();
        } elseif ($user->usertype === 'Agent') {
            $registration_quires = RegistrationInquiry::where('Agent_id', $user->id)
                ->whereNull('deleted_at')
                ->orderBy('id', 'desc')   // id ke hisaab se latest pehle
                ->get();
        } elseif ($user->usertype === 'DD') {
            $registration_quires = RegistrationInquiry::where('district', $user->district)
                ->whereNull('deleted_at')
                ->latest()
                ->get();
        } else {
            // Any other user type not allowed
            abort(403, 'Unauthorized access');
        }

        return view('agent.bhc_registration_inquiry', compact('registration_quires'));
    }
}
