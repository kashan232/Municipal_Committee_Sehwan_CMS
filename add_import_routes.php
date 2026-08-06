<?php
$path = 'c:\xampp\htdocs\Municipal_Committee_Sehwan_CMS\routes\web.php';
$content = file_get_contents($path);

$routes = <<<'EOD'
    Route::get('locations/import', [\App\Http\Controllers\LocationImportController::class, 'index'])->name('locations.import');
    Route::post('locations/import', [\App\Http\Controllers\LocationImportController::class, 'store'])->name('locations.import.store');
    Route::get('locations/download-template/{type}', [\App\Http\Controllers\LocationImportController::class, 'downloadTemplate'])->name('locations.download_template');
EOD;

if (strpos($content, 'locations/import') === false) {
    $content = str_replace(
        "Route::resource('ucs', \App\Http\Controllers\UcController::class);",
        "Route::resource('ucs', \App\Http\Controllers\UcController::class);\n" . $routes,
        $content
    );
    file_put_contents($path, $content);
    echo "Routes appended.";
} else {
    echo "Routes already exist.";
}
