<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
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
            $districts = \App\Models\District::orderBy('district_name')->get();
            return view('agent.bhc_complaints_form', compact('districts'));
        } else {
            // User is not authenticated, return 401 unauthorized
            abort(401);
        }
    }


    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->back();
        }

        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'district_id' => 'required',
            'taluka_id' => 'required',
            'uc_id' => 'required',
            'complaint_type' => 'required',
            'description' => 'required',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120'
        ]);

        $attachmentPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/complaints'), $filename);
                $attachmentPaths[] = 'uploads/complaints/' . $filename;
            }
        }

        Complaint::create([
            'Agent_id' => Auth::id(),
            'name' => $request->name,
            'father_name' => $request->father_name,
            'cnic' => $request->cnic,
            'phone' => $request->phone,
            'district_id' => $request->district_id,
            'taluka_id' => $request->taluka_id,
            'uc_id' => $request->uc_id,
            'complaint_type' => $request->complaint_type,
            'other_complaint_type' => $request->other_complaint_type,
            'description' => $request->description,
            'attachment' => !empty($attachmentPaths) ? json_encode($attachmentPaths) : null,
            'complain_status' => 'pending',
            'status' => 'pending'
        ]);

        return back()->with('success', 'Complaint registered successfully!');
    }

    public function bhc_complaints(Request $request)
    {
        if (!Auth::check()) {
            abort(401); // Unauthorized
        }

        $user = Auth::user();
        $status = $request->get('status'); // query string se status lo
        $agent_id = $request->get('agent_id');

        // Allow Admin or DD to filter by agent
        if ($user->usertype === 'admin' || $user->usertype === 'Director_General') {
            $query = Complaint::whereNull('deleted_at');
        } elseif ($user->usertype === 'Agent') {
            $query = Complaint::where('Agent_id', $user->id)
                ->whereNull('deleted_at');
        } elseif ($user->usertype === 'DD') {
            $query = Complaint::where('district', $user->district)
                ->whereNull('deleted_at');
        } else {
            abort(403, 'Unauthorized access');
        }
        // ✅ Status filter lagao agar diya gaya ho
        if ($status) {
            $query->where('complain_status', $status);
        }

        // ✅ Agent filter lagao agar diya gaya ho aur user admin/DD ho
        if ($agent_id && ($user->usertype === 'admin' || $user->usertype === 'Director_General' || $user->usertype === 'DD')) {
            $query->where('Agent_id', $agent_id);
        }

        $complaints = $query->with(['district', 'taluka', 'uc', 'remarks', 'agent'])->latest()->get();

        // Get agents list for dropdown filter
        $agents = \App\Models\User::whereHas('roles', function($q) {
            $q->where('name', 'Agent');
        })->orWhere('usertype', 'Agent')->get();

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

            $complaint->days_aging = max(0, $workingDays - 1);

            return $complaint;
        });

        return view('agent.bhc_complaints', compact('complaints', 'status', 'agents', 'agent_id'));
    }



    public function takeAction(Request $request, $id)
    {
        $request->validate([
            'complain_status' => 'required',
            'complain_note' => 'required',
        ]);

        $complaint = Complaint::findOrFail($id);
        $complaint->complain_status = $request->complain_status;
        $complaint->complain_note = $request->complain_note;
        $complaint->save();

        // Save into history/remarks
        \App\Models\ComplainRemark::create([
            'complain_id' => $complaint->id,
            'complain_cnic' => $complaint->cnic,
            'remark' => $request->complain_note,
            'status' => $request->complain_status
        ]);

        return redirect()->back()->with('success', 'Complaint updated successfully.');
    }

    public function bhcregistrationinquirystore(Request $request)
    {
        $request->validate([
            'contact_number' => 'required',
            'cnic' => 'required',
            'district'     => 'required',
            'name'   => 'nullable',
        ]);
        $Agent_id = Auth::id();

        RegistrationInquiry::create([
            'Agent_id'       => $Agent_id,
            'contact_number' => $request->contact_number,
            'cnic' => $request->cnic,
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

    public function edit($id)
    {
        if (!Auth::check()) abort(401);
        $complaint = Complaint::findOrFail($id);
        $districts = \App\Models\District::orderBy('district_name')->get();
        $talukas = \App\Models\Tehsil::where('district_id', $complaint->district_id)->orderBy('tehsil_name')->get();
        $ucs = \App\Models\Uc::where('tehsil_id', $complaint->taluka_id)->orderBy('uc_name')->get();
        return view('agent.bhc_complaints_edit', compact('complaint', 'districts', 'talukas', 'ucs'));
    }

    public function update(Request $request, $id)
    {
        if (!Auth::check()) abort(401);
        
        $complaint = Complaint::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'district_id' => 'required',
            'taluka_id' => 'required',
            'uc_id' => 'required',
            'complaint_type' => 'required',
            'description' => 'required',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120'
        ]);

        if ($request->hasFile('attachments')) {
            $attachmentPaths = [];
            // Retrieve existing attachments if they exist
            if ($complaint->attachment) {
                $existing = json_decode($complaint->attachment, true);
                if (is_array($existing)) {
                    $attachmentPaths = $existing;
                } else {
                    $attachmentPaths = [$complaint->attachment];
                }
            }

            foreach ($request->file('attachments') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/complaints'), $filename);
                $attachmentPaths[] = 'uploads/complaints/' . $filename;
            }
            $complaint->attachment = json_encode($attachmentPaths);
        }

        $complaint->name = $request->name;
        $complaint->father_name = $request->father_name;
        $complaint->cnic = $request->cnic;
        $complaint->phone = $request->phone;
        $complaint->district_id = $request->district_id;
        $complaint->taluka_id = $request->taluka_id;
        $complaint->uc_id = $request->uc_id;
        $complaint->complaint_type = $request->complaint_type;
        $complaint->other_complaint_type = $request->other_complaint_type;
        $complaint->description = $request->description;
        
        $complaint->save();

        return redirect()->route('bhc-complaints')->with('success', 'Complaint updated successfully!');
    }

    public function delete($id)
    {
        if (!Auth::check()) abort(401);
        $complaint = Complaint::findOrFail($id);
        $complaint->delete();
        return back()->with('success', 'Complaint deleted successfully!');
    }
}
