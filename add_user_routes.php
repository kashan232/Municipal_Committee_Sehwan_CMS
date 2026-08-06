<?php
$path = 'c:\xampp\htdocs\Municipal_Committee_Sehwan_CMS\routes\web.php';
$content = file_get_contents($path);

$routes = <<<'EOD'
    Route::resource('users', \App\Http\Controllers\UserController::class);
    Route::resource('roles', \App\Http\Controllers\RoleController::class);
    Route::resource('permissions', \App\Http\Controllers\PermissionController::class);
EOD;

if (strpos($content, "Route::resource('roles'") === false) {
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
