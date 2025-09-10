<?php

use App\Http\Controllers\ComplainRemarkController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Exports\TypeExcel;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\BHCComplainFormController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\ICTComplainFormController;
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

Route::get('/complaints-extension', [FormController::class, 'complaints_extension'])->name('complaints-extension');
Route::get('/complaints-bhc', [FormController::class, 'complaints_bhc'])->name('complaints-bhc');
Route::get('/get-talukas/{district_id}', [FormController::class, 'getTalukas'])->name('get.talukas');
Route::post('/complaints/store', [FormController::class, 'store'])->name('complaints.store');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');


Route::get('/home', [ComplaintController::class, 'home'])->middleware('auth')->name('home');
Route::get('/home-chart', [ComplaintController::class, 'homechart'])->name('home-chart');
// Agent-specific
Route::get('/admin/bhc-complaints/{agent_id}', [ComplaintController::class, 'bhcByAgent'])->name('admin.bhc.agent');
Route::get('/admin/extension-complaints/{agent_id}', [ComplaintController::class, 'extensionByAgent'])->name('admin.extension.agent');

Route::get('/agents', [AgentController::class, 'agents'])->name('agents');
Route::post('/agents/store', [AgentController::class, 'store'])->name('agents.store');
Route::post('/agents/update/{id}', [AgentController::class, 'update'])->name('agents.update');

Route::get('/bhc-complaints-form', [BHCComplainFormController::class, 'bhc_complaints_form'])->name('bhc-complaints-form');
Route::post('/bhc-complains/store', [BHCComplainFormController::class, 'store'])->name('bhc.complains.store');
Route::get('/bhc-complaints', [BHCComplainFormController::class, 'bhc_complaints'])->name('bhc-complaints');
Route::post('/bhc-complaint/action/{id}', [BHCComplainFormController::class, 'takeAction'])->name('bhc_complaint.action');
Route::post('/bhc-registration/inquiry/store', [BHCComplainFormController::class, 'bhcregistrationinquirystore'])->name('bhc.registration.inquiry.store');
Route::get('/bhc-registration-inquiry', [BHCComplainFormController::class, 'bhc_registration_inquiry'])->name('bhc-registration-inquiry');


Route::get('/Ict-complaints-form', [ICTComplainFormController::class, 'Ict_complaints_form'])->name('Ict-complaints-form');
Route::post('/extension-complaints/store', [ICTComplainFormController::class, 'store'])->name('extension.complaints.store');
Route::get('/extension-complaints', [ICTComplainFormController::class, 'extension_complaints'])->name('extension-complaints');
Route::put('/complaints/update-status/{id}', [ICTComplainFormController::class, 'updateStatus'])->name('complaint.update.status');


Route::get('/all-complaints', [ComplaintController::class, 'all_complaints'])->name('all-complaints');
Route::get('/not-process-complaints', [ComplaintController::class, 'not_process_complaints'])->name('not-process-complaints');
Route::get('/in-process-complaints', [ComplaintController::class, 'in_process_complaints'])->name('in-process-complaints');
Route::get('/closed-complaints', [ComplaintController::class, 'closed_complaints'])->name('closed-complaints');
Route::get('/Incomplete-complaints', [ComplaintController::class, 'Incomplete_complaints'])->name('Incomplete-complaints');
Route::get('/view-complaints/{id}/{cnic}', [ComplaintController::class, 'view_complaints'])->name('view-complaints');

Route::get('/all-District', [ComplaintController::class, 'all_District'])->name('all-District');
Route::get('/all-Talukas', [ComplaintController::class, 'all_Talukas'])->name('all-Talukas');

Route::post('/action-on-complaint', [ComplainRemarkController::class, 'action_on_complaint'])->name('action-on-complaint');

Route::get('/Reporting-by-date', [ComplaintController::class, 'Reporting_by_date'])->name('Reporting-by-date');
Route::get('/Reporting-by-filters', [ComplaintController::class, 'Reporting_by_filters'])->name('Reporting-by-filters');
Route::get('/Reporting-by-districts', [ComplaintController::class, 'Reporting_by_districts'])->name('Reporting-by-districts');
Route::get('/Reporting-by-search', [ComplaintController::class, 'Reporting_by_search'])->name('Reporting-by-search');
Route::get('/search-complaints-by-cnic', [ComplaintController::class, 'search_complaints_by_cnic'])->name('search-complaints-by-cnic');
Route::get('/search-complaints-by-date', [ComplaintController::class, 'search_complaints_by_date'])->name('search-complaints-by-date');
Route::get('/get-talukas-report', [ComplaintController::class, 'get_talukas_report'])->name('get-talukas-report');
Route::get('/search-complaints-by-filters', [ComplaintController::class, 'search_complaints_by_filters'])->name('search-complaints-by-filters');
Route::get('/search-complaints-by-districts', [ComplaintController::class, 'search_complaints_by_districts'])->name('search-complaints-by-districts');
Route::get('/Reporting-by-type', [ComplaintController::class, 'Reporting_by_type'])->name('Reporting-by-type');
Route::get('/search-complaints-by-type', [ComplaintController::class, 'search_complaints_by_type'])->name('search-complaints-by-type');


Route::get('/type-export-excel', function (Request $request) {

    $nature_of_complaint = $request->input('nature_of_complaint');
    $district = $request->input('district');

    return Excel::download(new TypeExcel($nature_of_complaint,  $district), 'reports.xlsx');
})->middleware(['auth', 'verified'])->name('type-export-excel');



Route::get('/form', [ComplaintController::class, 'form'])->name('form');
Route::get('/complain/form', [ComplaintController::class, 'complain_form'])->name('complain-form');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
