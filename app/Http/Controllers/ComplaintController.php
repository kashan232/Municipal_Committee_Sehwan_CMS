<?php

namespace App\Http\Controllers;

use App\Models\BHCComplain;
use App\Models\ComplainRemark;
use App\Models\Complaint;
use App\Models\District;
use App\Models\RegistrationInquiry;
use App\Models\Tehsil;
use App\Models\Uc;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ComplaintController extends Controller
{

    public function home(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        $usertype = $user->usertype;

        if ($usertype == 'user') {
            return view('user.user_dashboard');
        }

        $query = Complaint::whereNull('deleted_at');

        if ($usertype === 'Agent') {
            $query->where('Agent_id', $user->id);
        } elseif ($usertype === 'DD') {
            $query->where('district_id', $user->district_id);
        }

        $bhcCount = (clone $query)->count();
        $bhcPending = (clone $query)->where('complain_status', 'pending')->count();
        $bhcResolved = (clone $query)->where('complain_status', 'resolved')->count();
        $bhcUnresolved = (clone $query)->where('complain_status', 'unresolved')->count();

        $agentPerformance = [];
        if ($usertype === 'admin' || $usertype === 'Director_General') {
            $agents = User::whereHas('roles', function($q) {
                $q->where('name', 'Agent');
            })->orWhere('usertype', 'Agent')->get();

            $agentPerformance = $agents->map(function ($agent) {
                return [
                    'name' => $agent->name,
                    'count' => Complaint::where('Agent_id', $agent->id)->whereNull('deleted_at')->count(),
                ];
            });
        }

        $locationStats = (clone $query)->with(['district', 'taluka', 'uc'])
            ->get()
            ->groupBy(function($comp) {
                return ($comp->district->district_name ?? 'Unknown') . ' - ' . ($comp->uc->uc_name ?? 'Unknown');
            })
            ->map(function($group) {
                return $group->count();
            })
            ->sortDesc()
            ->take(10);

        $standardCategories = [
            'Garbage / Solid Waste',
            'Water Supply Issue',
            'Street Lights Malfunction',
            'Drainage / Sewage Blockage',
            'Road / Street Damage',
            'Encroachment',
            'Dead Animals Removal',
            'Property / Municipal Tax Issue',
            'Sweeper Absence',
            'Illegal Construction',
            'Other'
        ];
        
        $categoryStatsRaw = (clone $query)
            ->get()
            ->groupBy(function($comp) {
                return $comp->complaint_type === 'Other' ? 'Other' : $comp->complaint_type;
            })
            ->map(function($group) {
                return $group->count();
            })->toArray();
            
        $categoryStats = [];
        foreach($standardCategories as $cat) {
            $categoryStats[$cat] = 0;
        }
        foreach($categoryStatsRaw as $cat => $count) {
            // Check if it's not null to avoid empty string key
            if ($cat) {
                $categoryStats[$cat] = $count;
            }
        }

        return view('agent.agent_dashboard', compact(
            'bhcCount', 'bhcPending', 'bhcResolved', 'bhcUnresolved',
            'agentPerformance', 'locationStats', 'categoryStats'
        ));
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


    // --- New Reporting Methods ---
    public function report_by_date(Request $request)
    {
        $query = Complaint::whereNull('deleted_at');
        if (Auth::user()->usertype == 'Agent') {
            $query->where('Agent_id', Auth::id());
        }
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }
        $complaints = $query->with(['district', 'taluka', 'uc'])->orderBy('id', 'desc')->get();
        return view('admin.reports.report_by_date', compact('complaints'));
    }

    public function report_by_location(Request $request)
    {
        $query = Complaint::whereNull('deleted_at');
        if (Auth::user()->usertype == 'Agent') {
            $query->where('Agent_id', Auth::id());
        }
        
        $req_districts = $request->filled('district_id') ? (array)$request->district_id : [];
        $req_talukas = $request->filled('taluka_id') ? (array)$request->taluka_id : [];
        $req_ucs = $request->filled('uc_id') ? (array)$request->uc_id : [];

        if (!empty($req_districts)) {
            $query->whereIn('district_id', $req_districts);
        }
        if (!empty($req_talukas)) {
            $query->whereIn('taluka_id', $req_talukas);
        }
        if (!empty($req_ucs)) {
            $query->whereIn('uc_id', $req_ucs);
        }
        
        $complaints = $query->with(['district', 'taluka', 'uc'])->orderBy('id', 'desc')->get();
        $districts = District::all();

        // Load lists for currently selected locations to keep dropdowns populated
        $talukasList = !empty($req_districts) ? Tehsil::whereIn('district_id', $req_districts)->get() : [];
        $ucsList = !empty($req_talukas) ? Uc::whereIn('tehsil_id', $req_talukas)->get() : [];

        return view('admin.reports.report_by_location', compact('complaints', 'districts', 'talukasList', 'ucsList'));
    }

    public function report_by_status(Request $request)
    {
        $query = Complaint::whereNull('deleted_at');
        if (Auth::user()->usertype == 'Agent') {
            $query->where('Agent_id', Auth::id());
        }
        
        if ($request->filled('status')) {
            $query->where('complain_status', $request->status);
        }
        $complaints = $query->with(['district', 'taluka', 'uc'])->orderBy('id', 'desc')->get();
        return view('admin.reports.report_by_status', compact('complaints'));
    }

    public function report_by_category(Request $request)
    {
        $query = Complaint::whereNull('deleted_at');
        if (Auth::user()->usertype == 'Agent') {
            $query->where('Agent_id', Auth::id());
        }
        
        if ($request->filled('category')) {
            $query->where('complaint_type', $request->category);
        }
        $complaints = $query->with(['district', 'taluka', 'uc'])->orderBy('id', 'desc')->get();
        $dbCategories = Complaint::whereNotNull('complaint_type')->select('complaint_type')->distinct()->pluck('complaint_type')->toArray();
        $standardCategories = [
            'Garbage / Solid Waste',
            'Water Supply Issue',
            'Street Lights Malfunction',
            'Drainage / Sewage Blockage',
            'Road / Street Damage',
            'Encroachment',
            'Dead Animals Removal',
            'Property / Municipal Tax Issue',
            'Sweeper Absence',
            'Illegal Construction',
            'Other'
        ];
        $categories = array_unique(array_merge($standardCategories, $dbCategories));
        return view('admin.reports.report_by_category', compact('complaints', 'categories'));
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

        return view('admin.reports.search_complaints_by_date', compact('bhcComplaints'));
    }









    public function search_complaints_by_filters(Request $request)
    {
        $districts = $request->input('districts', []);
        $tehsils = $request->input('tehsils', []);
        $bhcComplaints = collect();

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

        return view('admin.reports.search_complaints_by_filters', compact('bhcComplaints'));
    }


    public function search_complaints_by_districts(Request $request)
    {
        $district = $request->input('district');
        $bhcChecked = $request->has('bhc_complaint');

        $bhcComplaints = collect();

        if ($bhcChecked) {
            $bhcComplaints = \App\Models\BhcComplain::where('district', $district)->get();
        }

        return view('admin.reports.search_complaints_by_districts', [
            'bhcComplaints' => $bhcComplaints,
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
