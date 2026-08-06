<?php
$path = 'c:\xampp\htdocs\Municipal_Committee_Sehwan_CMS\routes\web.php';
$content = file_get_contents($path);

$routes = <<<'EOD'

// Location Management CRUD
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('districts', \App\Http\Controllers\DistrictController::class);
    Route::resource('talukas', \App\Http\Controllers\TalukaController::class);
    Route::resource('ucs', \App\Http\Controllers\UcController::class);
});
Route::get('/get-talukas-by-district/{id}', function($id) {
    return response()->json(\App\Models\Tehsil::where('district_id', $id)->get());
});

EOD;

if (strpos($content, 'Location Management CRUD') === false) {
    $content = str_replace("require __DIR__ . '/auth.php';", $routes . "\nrequire __DIR__ . '/auth.php';", $content);
    file_put_contents($path, $content);
    echo "Routes appended.";
} else {
    echo "Routes already exist.";
}
