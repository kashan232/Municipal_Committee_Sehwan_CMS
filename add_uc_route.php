<?php
$path = 'c:\xampp\htdocs\Municipal_Committee_Sehwan_CMS\routes\web.php';
$content = file_get_contents($path);

$route = <<<'EOD'
Route::get('/get-ucs-by-taluka/{id}', function($id) {
    return response()->json(\App\Models\Uc::where('tehsil_id', $id)->get());
});
EOD;

if (strpos($content, "/get-ucs-by-taluka/") === false) {
    $content = str_replace(
        "return response()->json(\App\Models\Tehsil::where('district_id', \$id)->get());\n});",
        "return response()->json(\App\Models\Tehsil::where('district_id', \$id)->get());\n});\n" . $route,
        $content
    );
    file_put_contents($path, $content);
    echo "Route appended.";
} else {
    echo "Route already exists.";
}
