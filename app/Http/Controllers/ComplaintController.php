<?php

namespace App\Http\Controllers;

use App\Models\BHCComplain;
use App\Models\ComplainRemark;
use App\Models\Complaint;
use App\Models\District;
use App\Models\ExtensionComplaint;
use App\Models\RegistrationInquiry;
use App\Models\Tehsil;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ComplaintController extends Controller
{

    public function home(Request $request)
    {

        if (Auth::id()) {
            $usertype = Auth()->user()->usertype;

            if ($usertype == 'user') {
                return view('user.user_dashboard');
            } else if ($usertype == 'Agent') {

                $Agent_id = Auth::id();

                // Total BHC counts
                $bhcCount      = BhcComplain::where('Agent_id', $Agent_id)->count();
                $bhcPending    = BhcComplain::where('Agent_id', $Agent_id)->where('complain_status', 'pending')->count();
                $bhcResolved   = BhcComplain::where('Agent_id', $Agent_id)->where('complain_status', 'resolved')->count();
                $bhcUnresolved = BhcComplain::where('Agent_id', $Agent_id)->where('complain_status', 'unresolved')->count();

                // map to the blade variable names you used
                $pendingCount  = $bhcPending;
                $resolvedCount = $bhcResolved;
                $unresolvedCount = $bhcUnresolved;

                // Extension Complaints
                $extensionCount = ExtensionComplaint::where('Agent_id', $Agent_id)->count();

                // Registration Inquiries
                $regInquiryCount = RegistrationInquiry::where('Agent_id', $Agent_id)->count();

                // District-wise counts with status split
                $bhcByDistrict = BhcComplain::where('Agent_id', $Agent_id)
                    ->select(
                        'district',
                        DB::raw("COUNT(*) as total_count"),
                        DB::raw("SUM(CASE WHEN complain_status = 'pending' THEN 1 ELSE 0 END) as pending_count"),
                        DB::raw("SUM(CASE WHEN complain_status = 'resolved' THEN 1 ELSE 0 END) as resolved_count"),
                        DB::raw("SUM(CASE WHEN complain_status = 'unresolved' THEN 1 ELSE 0 END) as unresolved_count")
                    )
                    ->groupBy('district')
                    ->get();


                $extByDistrict = ExtensionComplaint::where('Agent_id', $Agent_id)
                    ->select('district', DB::raw('count(*) as total'))
                    ->groupBy('district')
                    ->get();

                return view('agent.agent_dashboard', compact(
                    'bhcCount',
                    'bhcPending',
                    'bhcResolved',
                    'bhcUnresolved',
                    'pendingCount',
                    'resolvedCount',
                    'unresolvedCount',
                    'extensionCount',
                    'regInquiryCount',
                    'bhcByDistrict',
                    'extByDistrict'
                ));
            } else if ($usertype == 'admin') {

                $agents = User::where('usertype', 'Agent')->get();

                $agentCount = $agents->count();
                $bhcTotal = BhcComplain::whereNull('deleted_at')->count();
                $extTotal = ExtensionComplaint::whereNull('deleted_at')->count();

                $bhcByDistrict = BhcComplain::select('district', DB::raw('count(*) as total'))
                    ->whereNull('deleted_at')
                    ->groupBy('district')
                    ->get();

                $extByDistrict = ExtensionComplaint::select('district', DB::raw('count(*) as total'))
                    ->whereNull('deleted_at')
                    ->groupBy('district')
                    ->get();

                $agentPerformance = $agents->map(function ($agent) {
                    return [
                        'id' => $agent->id,
                        'name' => $agent->name,
                        'bhc_count' => BhcComplain::where('Agent_id', $agent->id)->whereNull('deleted_at')->count(),
                        'extension_count' => ExtensionComplaint::where('Agent_id', $agent->id)->whereNull('deleted_at')->count(),
                    ];
                });

                return view('admin.admin_dashboard', [
                    'agentCount' => $agentCount,
                    'bhcTotal' => $bhcTotal,
                    'extTotal' => $extTotal,
                    'agentPerformance' => $agentPerformance,
                    'bhcByDistrict' => $bhcByDistrict,
                    'extByDistrict' => $extByDistrict
                ]);
            } else if ($usertype == 'Director_General') {

                $agents = User::where('usertype', 'Agent')->get();

                $agentCount = $agents->count();
                // Total BHC counts
                $bhcCount      = BhcComplain::count();
                $bhcPending    = BhcComplain::where('complain_status', 'pending')->count();
                $bhcResolved   = BhcComplain::where('complain_status', 'resolved')->count();
                $bhcUnresolved = BhcComplain::where('complain_status', 'unresolved')->count();

                // map to the blade variable names you used
                $pendingCount  = $bhcPending;
                $resolvedCount = $bhcResolved;
                $unresolvedCount = $bhcUnresolved;

                // Extension Complaints
                $extensionCount = ExtensionComplaint::count();

                // Registration Inquiries
                $regInquiryCount = RegistrationInquiry::count();

                // District-wise counts with status split
                $bhcByDistrict = BhcComplain::select(
                        'district',
                        DB::raw("COUNT(*) as total_count"),
                        DB::raw("SUM(CASE WHEN complain_status = 'pending' THEN 1 ELSE 0 END) as pending_count"),
                        DB::raw("SUM(CASE WHEN complain_status = 'resolved' THEN 1 ELSE 0 END) as resolved_count"),
                        DB::raw("SUM(CASE WHEN complain_status = 'unresolved' THEN 1 ELSE 0 END) as unresolved_count")
                    )
                    ->groupBy('district')
                    ->get();


                $extByDistrict = ExtensionComplaint::select('district', DB::raw('count(*) as total'))
                    ->groupBy('district')
                    ->get();

                

                $agentPerformance = $agents->map(function ($agent) {
                    return [
                        'id' => $agent->id,
                        'name' => $agent->name,
                        'bhc_count' => BhcComplain::where('Agent_id', $agent->id)->whereNull('deleted_at')->count(),
                        'extension_count' => ExtensionComplaint::where('Agent_id', $agent->id)->whereNull('deleted_at')->count(),
                    ];
                });

                return view('admin.dg_dashboard', [
                    'agentCount' => $agentCount,
                    'bhcTotal' => $bhcCount,
                    'extTotal' => $extensionCount,
                    'agentPerformance' => $agentPerformance,
                    'bhcByDistrict' => $bhcByDistrict,
                    'extByDistrict' => $extByDistrict,
                    'regInquiryCount' => $regInquiryCount,
                    'pendingCount' => $pendingCount,
                    'resolvedCount' => $resolvedCount,
                    'unresolvedCount' => $unresolvedCount,
                ]);
            } else if ($usertype == 'DD') {
                $authUser     = Auth::user();
                $userDistrict = $authUser->district; // DD ka assigned district

                // Total BHC counts (district specific)
                $bhcCount      = BhcComplain::where('district', $userDistrict)->count();
                $bhcPending    = BhcComplain::where('district', $userDistrict)->where('complain_status', 'pending')->count();
                $bhcResolved   = BhcComplain::where('district', $userDistrict)->where('complain_status', 'resolved')->count();
                $bhcUnresolved = BhcComplain::where('district', $userDistrict)->where('complain_status', 'unresolved')->count();

                // Mapping to blade vars
                $pendingCount    = $bhcPending;
                $resolvedCount   = $bhcResolved;
                $unresolvedCount = $bhcUnresolved;

                // Extension Complaints (district specific)
                $extensionCount   = ExtensionComplaint::where('district', $userDistrict)->count();
                $regInquiryCount  = RegistrationInquiry::where('district', $userDistrict)->count();

                // BHC by district (sirf ek district hoga lekin status split karke bhejenge)
                $bhcByDistrict = BhcComplain::where('district', $userDistrict)
                    ->select(
                        'district',
                        DB::raw("COUNT(*) as total_count"),
                        DB::raw("SUM(CASE WHEN complain_status = 'pending' THEN 1 ELSE 0 END) as pending_count"),
                        DB::raw("SUM(CASE WHEN complain_status = 'resolved' THEN 1 ELSE 0 END) as resolved_count"),
                        DB::raw("SUM(CASE WHEN complain_status = 'unresolved' THEN 1 ELSE 0 END) as unresolved_count")
                    )
                    ->groupBy('district')
                    ->get();
                // Extension chart (sirf us district ka)
                $extByDistrict = ExtensionComplaint::where('district', $userDistrict)
                    ->select('district', DB::raw('count(*) as total'))
                    ->groupBy('district')
                    ->get();

                return view('dd.dd_dashboard', compact(
                    'bhcCount',
                    'bhcPending',
                    'bhcResolved',
                    'bhcUnresolved',
                    'pendingCount',
                    'resolvedCount',
                    'unresolvedCount',
                    'extensionCount',
                    'regInquiryCount',
                    'bhcByDistrict',
                    'extByDistrict'
                ));
            } else {
                return redirect()->back();
            }
        }
        // return view('dashboard');
    }

    public function bhcByAgent($agent_id)
    {
        $complaints = BhcComplain::with('agent')
            ->where('Agent_id', $agent_id)
            ->whereNull('deleted_at')
            ->latest()
            ->get();

        return view('agent.bhcByAgent', compact('complaints'));
    }

    public function extensionByAgent($agent_id)
    {
        $complaints = ExtensionComplaint::where('Agent_id', $agent_id)->whereNull('deleted_at')->latest()->get();
        return view('agent.extensionByAgent', compact('complaints'));
    }


    public function homechart(Request $request)
    {
        $districtName = $request->input('districtName');

        $notProcessCount = Complaint::where('district', $districtName)->where('status', 'Not Process Yet')->count();
        $inProcessCount = Complaint::where('district', $districtName)->where('status', 'In process')->count();
        $closedCount = Complaint::where('district', $districtName)->where('status', 'Closed')->count();

        return response()->json([
            'districtName' => $districtName,
            'notProcessCount' => $notProcessCount,
            'inProcessCount' => $inProcessCount,
            'closedCount' => $closedCount,
        ]);
    }
    public function all_complaints()
    {
        if (Auth::id()) {
            $all_complaints = Complaint::orderBy('id', 'desc')->paginate(30);
            return view('admin.complaints.all_complaints', ['all_complaints' => $all_complaints]);
        } else {
            // User is not authenticated, return 401 unauthorized
            abort(401);
        }
    }

    public function not_process_complaints()
    {
        if (Auth::id()) {
            // Retrieve all complaints sorted by ID in descending order
            $not_process_complaints = Complaint::where('status', 'Not Process Yet')->orderBy('id', 'desc')->get();
            // dd($not_process_complaints);
            return view('admin.complaints.not_process_complaints', ['not_process_complaints' => $not_process_complaints]);
        } else {
            // User is not authenticated, return 401 unauthorized
            abort(401);
        }
    }

    public function in_process_complaints()
    {
        if (Auth::id()) {
            // Retrieve all complaints sorted by ID in descending order
            $In_process_complaints = Complaint::where('status', 'In process')->orderBy('id', 'desc')->get();
            // dd($not_process_complaints);
            return view('admin.complaints.in_process_complaints', ['In_process_complaints' => $In_process_complaints]);
        } else {
            // User is not authenticated, return 401 unauthorized
            abort(401);
        }
    }

    public function closed_complaints()
    {
        if (Auth::id()) {
            // Retrieve all complaints sorted by ID in descending order
            $Closed_complaints = Complaint::where('status', 'Closed')->orderBy('id', 'desc')->get();
            // dd($Closed_complaints);
            return view('admin.complaints.closed_complaints', ['Closed_complaints' => $Closed_complaints]);
        } else {
            // User is not authenticated, return 401 unauthorized
            abort(401);
        }
    }

    public function Incomplete_complaints()
    {
        if (Auth::id()) {
            // Retrieve all complaints sorted by ID in descending order
            $Incomplete_complaints = Complaint::where('status', 'Incomplete')->orderBy('id', 'desc')->paginate(30);
            // dd($Incomplete_complaints);
            return view('admin.complaints.Incomplete_complaints', ['Incomplete_complaints' => $Incomplete_complaints]);
        } else {
            // User is not authenticated, return 401 unauthorized
            abort(401);
        }
    }

    public function view_complaints($id, $cnic)
    {
        if (Auth::id()) {
            // Retrieve all complaints sorted by ID in descending order
            // $view_complaints = Complaint::FindOrFail($id);
            $view_complaints = Complaint::where('id', $id)
                ->where('cnic', $cnic)
                ->firstOrFail();
            // Retrieve the related complaint remarks
            $complaint_remarks = ComplainRemark::where('complain_id', $view_complaints->id)
                ->where('complain_cnic', $view_complaints->cnic)
                ->get();

            // dd($complaint_remarks);
            return view('admin.complaints.view_complaints', ['view_complaints' => $view_complaints, 'complaint_remarks' => $complaint_remarks]);
        } else {
            // User is not authenticated, return 401 unauthorized
            abort(401);
        }
    }

    public function all_District()
    {
        if (Auth::id()) {
            // Retrieve all complaints sorted by ID in descending order
            $all_districts = District::all();
            // dd($all_complaints);
            return view('admin.all_districts', ['all_districts' => $all_districts]);
        } else {
            // User is not authenticated, return 401 unauthorized
            abort(401);
        }
    }

    public function all_Talukas()
    {
        if (Auth::id()) {
            $Talukas = Tehsil::all();
            // dd($all_complaints);
            return view('admin.all_talukas', ['Talukas' => $Talukas]);
        } else {
            // User is not authenticated, return 401 unauthorized
            abort(401);
        }
    }


    public function Reporting_by_date()
    {
        $user = Auth::user();

        return view('admin.reports.Reporting_by_date', [
            'authUserType' => $user->usertype,
            'authDistrict' => $user->district,
        ]);
    }

    public function Reporting_by_filters()
    {
        return view('admin.reports.Reporting_by_filters');
    }

    public function Reporting_by_districts()
    {
        return view('admin.reports.Reporting_by_districts');
    }

    public function Reporting_by_search()
    {
        return view('admin.reports.Reporting_by_search');
    }
    public function get_talukas_report(Request $request)
    {
        $selectedDistrict = $request->input('district');
        // Perform logic to fetch talukas based on the selected district
        $talukas = Tehsil::where('district_id', $selectedDistrict)->pluck('tehsil_name')->toArray();
        return response()->json(['talukas' => $talukas]);
    }
    public function search_complaints_by_cnic(Request $request)
    {
        $cnic = $request->input('cnic');
        // Perform your query to search complaints by CNIC
        $complaints = Complaint::where('cnic', $cnic)->get();
        return response()->json(['complaints' => $complaints]);
    }

    public function search_complaints_by_date(Request $request)
    {
        // dd($request);
        $startDate = $request->input('startDate');
        $endDate = $request->input('endDate') . ' 23:59:59';
        $districts = $request->input('district', []);
        $statuses = $request->input('status', []);
        $user = Auth::user();
        $bhcComplaints = collect();
        $extensionComplaints = collect();

        // ----------------- BHC Complaint Search -----------------
        if ($request->has('bhc_complaint')) {
            $query = BhcComplain::with('agent')
                ->whereBetween('created_at', [$startDate, $endDate]);
            // Agent specific
            if ($user->usertype === 'Agent') {
                $query->where('Agent_id', $user->id);
            }

            // DD specific
            if ($user->usertype === 'DD') {
                $query->where('district', $user->district);
            }

            // District filter (apply only if not "all")
            if (!in_array('all', $districts) && !empty($districts)) {
                $query->whereIn('district', $districts);
            }

            // Status filter
            if (!empty($statuses)) {
                $query->whereIn('complain_status', $statuses);
            }

            $bhcComplaints = $query->get();
        }

        // ----------------- Extension Complaint Search -----------------
        if ($request->has('extension_complaint')) {
            $query = ExtensionComplaint::whereBetween('created_at', [$startDate, $endDate]);

            if ($user->usertype === 'Agent') {
                $query->where('Agent_id', $user->id);
            }

            if ($user->usertype === 'DD') {
                $query->where('district', $user->district);
            }

            if (!in_array('all', $districts) && !empty($districts)) {
                $query->whereIn('district', $districts);
            }

            if (!empty($statuses)) {
                $query->whereIn('complain_status', $statuses);
            }

            $extensionComplaints = $query->get();
        }

        return view('admin.reports.search_complaints_by_date', compact('bhcComplaints', 'extensionComplaints'));
    }









    public function search_complaints_by_filters(Request $request)
    {
        $districts = $request->input('districts', []);
        $tehsils = $request->input('tehsils', []);
        $bhcComplaints = collect();
        $extensionComplaints = collect();

        // Check for 'All' district
        $allDistricts = in_array('All', $districts);
        $allTehsils = in_array('All', $tehsils);

        if ($request->has('bhc_complaint')) {
            $query = BhcComplain::with('agent');

            if (!$allDistricts) {
                $query->whereIn('district', $districts);
            }

            if (!$allTehsils) {
                $query->whereIn('tappa', $tehsils);
            }

            $bhcComplaints = $query->get();
        }

        if ($request->has('extension_complaint')) {
            $query = ExtensionComplaint::query();

            if (!$allDistricts) {
                $query->whereIn('district', $districts);
            }

            if (!$allTehsils) {
                $query->whereIn('tehsil', $tehsils);
            }

            $extensionComplaints = $query->get();
        }

        return view('admin.reports.search_complaints_by_filters', compact('bhcComplaints', 'extensionComplaints'));
    }


    public function search_complaints_by_districts(Request $request)
    {
        $district = $request->input('district');
        $bhcChecked = $request->has('bhc_complaint');
        $extensionChecked = $request->has('extension_complaint');

        $bhcComplaints = collect();
        $extensionComplaints = collect();

        if ($bhcChecked) {
            $bhcComplaints = \App\Models\BhcComplain::where('district', $district)->get();
        }

        if ($extensionChecked) {
            $extensionComplaints = \App\Models\ExtensionComplaint::where('district', $district)->get();
        }

        return view('admin.reports.search_complaints_by_districts', [
            'bhcComplaints' => $bhcComplaints,
            'extensionComplaints' => $extensionComplaints,
            'district' => $district,
        ]);
    }


    public function Reporting_by_type()
    {
        return view('admin.reports.Reporting_by_type');
    }

    public function search_complaints_by_type(Request $request)
    {
        $nature_of_complaint = $request->input('nature_of_complaint');
        $complaints = Complaint::where('nature_of_complaint', $nature_of_complaint)->paginate(30);
        // dd($complaints);
        return view('admin.reports.search_complaints_by_type', ['complaints' => $complaints]);
    }



    public function form(Request $request)
    {
        return view('admin.form');
    }

    public function complain_form(Request $request)
    {
        return view('admin.complain_form');
    }

    public function get_districts(Request $request)
    {
        try {
            $districts = District::all()->pluck('district_name');

            return response()->json([
                'success' => true,
                'data' => $districts,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching districts',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getTalukas(Request $request)
    {
        try {
            $selectedDistrict = $request->input('district');

            // Perform logic to fetch talukas based on the selected district
            $talukas = Tehsil::where('district_id', $selectedDistrict)->pluck('tehsil_name');

            return response()->json([
                'success' => true,
                'data' => $talukas, // Replace with actual talukas data
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching talukas',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function store_complain(Request $request)
    {
        try {
            $complains = Complaint::create([
                'name' => $request->input('name'),
                'fathername' => $request->input('fathername'),
                'cnic' => $request->input('cnic'),
                'incorrect_cnic' => $request->input('incorrect_cnic'),
                'correct_cnic' => $request->input('correct_cnic'),
                'district' => $request->input('district'),
                'taluka' => $request->input('taluka'),
                'contact' => $request->input('contact'),
                'nature_of_complaint' => $request->input('nature_of_complaint'),
                'date_of_birth' => $request->input('date_of_birth'),
                'cnic_issuance_date' => $request->input('cnic_issuance_date'),
                'other_descrpition' => $request->input('other_descrpition'),
                'status' => 'Not Process Yet',
            ]);
            if ($complains) {
                return response()->json([
                    'message' => 'Your complain is successfully submit',
                    'status' => 'Success'
                ], 200);
            } else {
                return response()->json([
                    'message' => 'Try Again',
                    'status' => 'Failed'
                ], 401);
            }
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Internal Server Error',
                'status' => 'Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
