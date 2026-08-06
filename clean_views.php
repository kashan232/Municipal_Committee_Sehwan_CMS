<?php
$files = [
    'c:\xampp\htdocs\Municipal_Committee_Sehwan_CMS\resources\views\admin\admin_dashboard.blade.php',
    'c:\xampp\htdocs\Municipal_Committee_Sehwan_CMS\resources\views\agent\agent_dashboard.blade.php'
];

foreach ($files as $path) {
    if (!file_exists($path)) continue;
    $content = file_get_contents($path);

    // Remove Extension Complaints Card
    $content = preg_replace('/<div class="col-xl-4 col-md-6">\s*<a href="[^"]*" class="dashboard-link">\s*<div class="dashboard-card">\s*<div class="d-flex align-items-center">\s*<div class="dashboard-icon bg-warning text-white">\s*<i class="fas fa-tools"><\/i>\s*<\/div>\s*<div>\s*<p class="dashboard-title"> Extension Complaints<\/p>\s*<h3 class="dashboard-value">\{\{ \$extTotal \}\}<\/h3>\s*<\/div>\s*<\/div>\s*<\/div>\s*<\/a>\s*<\/div>/s', '', $content);
    
    // Alternative extension card formatting from dg_dashboard style if applied
    $content = preg_replace('/<div class="col-md-4 mb-4">\s*<a href="[^"]*" style="[^"]*" class="text-dark">\s*<div class="dashboard-card">\s*<div class="dashboard-icon bg-primary-custom">\s*<i class="fas fa-comments"><\/i>\s*<\/div>\s*<div>\s*<h5>Extension Complaints<\/h5>\s*<h3>\{\{ \$extTotal \}\}<\/h3>\s*<\/div>\s*<\/div>\s*<\/a>\s*<\/div>/s', '', $content);

    $content = preg_replace('/<div class="col-md-4 mb-4">\s*<a href="[^"]*" style="text-decoration: none!important;" class="text-dark">\s*<div class="dashboard-card">\s*<div class="dashboard-icon bg-primary-custom">\s*<i class="fas fa-comments"><\/i>\s*<\/div>\s*<div>\s*<h5>Extension Complaints<\/h5>\s*<h3>\{\{ \$extensionCount \}\}<\/h3>\s*<\/div>\s*<\/div>\s*<\/a>\s*<\/div>/s', '', $content);
    $content = preg_replace('/<div class="col-xl-4 col-md-6">\s*<a href="[^"]*" class="dashboard-link">\s*<div class="dashboard-card">\s*<div class="d-flex align-items-center">\s*<div class="dashboard-icon bg-primary text-white">\s*<i class="fas fa-tools"><\/i>\s*<\/div>\s*<div>\s*<p class="dashboard-title"> Extension Complaints<\/p>\s*<h3 class="dashboard-value">\{\{ \$extensionCount \}\}<\/h3>\s*<\/div>\s*<\/div>\s*<\/div>\s*<\/a>\s*<\/div>/s', '', $content);


    // Remove from Agent Performance Table
    $content = preg_replace('/<th>Extension Forms Filled<\/th>/', '', $content);
    $content = preg_replace('/<td><a href="\{\{ route\(\'admin\.extension\.agent\', \$agent\[\'id\'\]\) \}\}">\{\{ \$agent\[\'extension_count\'\] \}\}<\/a><\/td>/', '', $content);

    // Remove from Chart dataset
    $content = preg_replace('/\s*data-ext-districts="\{\{ json_encode\(\$extByDistrict->pluck\(\'district\'\)\) \}\}"/', '', $content);
    $content = preg_replace('/\s*data-ext-counts="\{\{ json_encode\(\$extByDistrict->pluck\(\'total\'\)\) \}\}"/', '', $content);

    // Remove Extension Chart div
    $content = preg_replace('/<!-- Chart 2 -->\s*<div class="row mt-4">\s*<div class="col-md-12">\s*<div class="chart-box p-3 bg-white shadow rounded">\s*<h5 class="mb-3">📈 Extension Complaints by District<\/h5>\s*<div id="extensionChart"><\/div>\s*<\/div>\s*<\/div>\s*<\/div>/s', '', $content);
    
    // JS cleanup
    $content = preg_replace('/\s*const extDistricts = JSON\.parse.*?;\n\s*const extCounts = JSON\.parse.*?;/s', '', $content);
    $content = preg_replace('/\s*\/\/ Extension Chart\s*const extOptions = \{.*?\};\n/s', '', $content);
    $content = preg_replace('/\s*new ApexCharts\(document\.querySelector\("#extensionChart"\), extOptions\)\.render\(\);/', '', $content);

    file_put_contents($path, $content);
    echo "Cleaned $path\n";
}
