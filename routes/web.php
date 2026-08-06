<?php

use App\Http\Controllers\ComplainRemarkController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Exports\TypeExcel;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\BHCComplainFormController;
use App\Http\Controllers\FormController;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// dne
Route::get('/', function () {
    return view('welcome');
});

Route::get('/complaints-bhc', [FormController::class, 'complaints_bhc'])->name('complaints-bhc');
Route::get('/get-talukas/{district_id}', [FormController::class, 'getTalukas'])->name('get.talukas');
Route::post('/complaints/store', [FormController::class, 'store'])->name('complaints.store');

Route::get('/home', [ComplaintController::class, 'home'])->middleware('auth')->name('home');
Route::get('/home-chart', [ComplaintController::class, 'homechart'])->name('home-chart');
// Agent-specific
Route::get('/admin/bhc-complaints/{agent_id}', [ComplaintController::class, 'bhcByAgent'])->name('admin.bhc.agent');

Route::get('/agents', [AgentController::class, 'agents'])->name('agents');
Route::post('/agents/store', [AgentController::class, 'store'])->name('agents.store');
Route::post('/agents/update/{id}', [AgentController::class, 'update'])->name('agents.update');

Route::get('/bhc-complaints-form', [BHCComplainFormController::class, 'bhc_complaints_form'])->name('bhc-complaints-form');
Route::post('/bhc-complains/store', [BHCComplainFormController::class, 'store'])->name('bhc.complains.store');
Route::get('/bhc-complaints', [BHCComplainFormController::class, 'bhc_complaints'])->name('bhc-complaints');
Route::post('/bhc-complaint/action/{id}', [BHCComplainFormController::class, 'takeAction'])->name('bhc_complaint.action');
Route::get('/bhc-complaint/edit/{id}', [BHCComplainFormController::class, 'edit'])->name('bhc_complaint.edit');
Route::put('/bhc-complaint/update/{id}', [BHCComplainFormController::class, 'update'])->name('bhc_complaint.update');
Route::delete('/bhc-complaint/delete/{id}', [BHCComplainFormController::class, 'delete'])->name('bhc_complaint.delete');
Route::post('/bhc-registration/inquiry/store', [BHCComplainFormController::class, 'bhcregistrationinquirystore'])->name('bhc.registration.inquiry.store');
Route::get('/bhc-registration-inquiry', [BHCComplainFormController::class, 'bhc_registration_inquiry'])->name('bhc-registration-inquiry');

// Restored old routes that were accidentally deleted
Route::get('/all-complaints', [ComplaintController::class, 'all_complaints'])->name('all-complaints');
Route::get('/not-process-complaints', [ComplaintController::class, 'not_process_complaints'])->name('not-process-complaints');
Route::get('/in-process-complaints', [ComplaintController::class, 'in_process_complaints'])->name('in-process-complaints');
Route::get('/closed-complaints', [ComplaintController::class, 'closed_complaints'])->name('closed-complaints');
Route::get('/Incomplete-complaints', [ComplaintController::class, 'Incomplete_complaints'])->name('Incomplete-complaints');
Route::get('/view-complaints/{id}/{cnic}', [ComplaintController::class, 'view_complaints'])->name('view-complaints');

Route::get('/all-District', [ComplaintController::class, 'all_District'])->name('all-District');
Route::get('/all-Talukas', [ComplaintController::class, 'all_Talukas'])->name('all-Talukas');
Route::post('/action-on-complaint', [ComplainRemarkController::class, 'action_on_complaint'])->name('action-on-complaint');

Route::get('/form', [ComplaintController::class, 'form'])->name('form');
Route::get('/complain/form', [ComplaintController::class, 'complain_form'])->name('complain-form');

// --- New Reporting Module Routes ---
Route::middleware('auth')->group(function () {
    Route::get('/reports/by-date', [ComplaintController::class, 'report_by_date'])->name('reports.date');
    Route::get('/reports/by-location', [ComplaintController::class, 'report_by_location'])->name('reports.location');
    Route::get('/reports/by-status', [ComplaintController::class, 'report_by_status'])->name('reports.status');
    Route::get('/reports/by-category', [ComplaintController::class, 'report_by_category'])->name('reports.category');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Location Management CRUD
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('districts', \App\Http\Controllers\DistrictController::class);
    Route::resource('talukas', \App\Http\Controllers\TalukaController::class);
    Route::resource('ucs', \App\Http\Controllers\UcController::class);
    Route::resource('users', \App\Http\Controllers\UserController::class);
    Route::resource('roles', \App\Http\Controllers\RoleController::class);
    Route::resource('permissions', \App\Http\Controllers\PermissionController::class);
    Route::get('locations/import', [\App\Http\Controllers\LocationImportController::class, 'index'])->name('locations.import');
    Route::post('locations/import', [\App\Http\Controllers\LocationImportController::class, 'store'])->name('locations.import.store');
    Route::get('locations/download-template/{type}', [\App\Http\Controllers\LocationImportController::class, 'downloadTemplate'])->name('locations.download_template');
});
Route::get('/get-talukas-by-district/{id}', function($id) {
    return response()->json(\App\Models\Tehsil::where('district_id', $id)->get());
});
Route::get('/get-ucs-by-taluka/{id}', function($id) {
    return response()->json(\App\Models\Uc::where('tehsil_id', $id)->get());
});
Route::get('/get-talukas-by-districts', function(Request $request) {
    return response()->json(\App\Models\Tehsil::whereIn('district_id', $request->ids ?? [])->get());
});
Route::get('/get-ucs-by-talukas', function(Request $request) {
    return response()->json(\App\Models\Uc::whereIn('tehsil_id', $request->ids ?? [])->get());
});

require __DIR__ . '/auth.php';
