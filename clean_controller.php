<?php
$path = 'c:\xampp\htdocs\Municipal_Committee_Sehwan_CMS\app\Http\Controllers\ComplaintController.php';
$content = file_get_contents($path);

// Remove use App\Models\ExtensionComplaint;
$content = preg_replace('/use App\\\\Models\\\\ExtensionComplaint;\r?\n/', '', $content);

// Remove extension variables
$content = preg_replace('/\s*\/\/ Extension Complaints\s*\$extensionCount = ExtensionComplaint::[^;]+;/', '', $content);
$content = preg_replace('/\s*\$extensionCount = ExtensionComplaint::[^;]+;/', '', $content);
$content = preg_replace('/\s*\$extTotal = ExtensionComplaint::[^;]+;/', '', $content);
$content = preg_replace('/\s*\$extByDistrict = ExtensionComplaint::[^{}]+->get\(\);/', '', $content);

$content = preg_replace('/\s*\'extension_count\' => ExtensionComplaint::[^;]+,/', '', $content);

// Remove from compact arrays
$content = preg_replace('/\s*\'extensionCount\',/', '', $content);
$content = preg_replace('/\s*\'extByDistrict\'/', '', $content);
$content = preg_replace('/\s*\'extTotal\' => \$extTotal,/', '', $content);
$content = preg_replace('/\s*\'extByDistrict\' => \$extByDistrict,/', '', $content);

// Remove extensionByAgent method
$content = preg_replace('/\s*public function extensionByAgent.*?\{.*?return view\(\'agent\.extensionByAgent\', compact\(\'complaints\'\)\);\r?\n\s*\}/s', '', $content);

// Remove from search_complaints_by_date
$content = preg_replace('/\s*\$extensionComplaints = collect\(\);/', '', $content);
$content = preg_replace('/\s*\/\/ ----------------- Extension Complaint Search -----------------.*?\$extensionComplaints = \$query->get\(\);\r?\n\s*\}/s', '', $content);
$content = preg_replace('/, \'extensionComplaints\'/', '', $content);
$content = preg_replace('/\'extensionComplaints\', /', '', $content);

// Remove from search_complaints_by_filters
$content = preg_replace('/\s*if \(\$request->has\(\'extension_complaint\'\)\) \{.*?\$extensionComplaints = \$query->get\(\);\r?\n\s*\}/s', '', $content);

// Remove from search_complaints_by_districts
$content = preg_replace('/\s*\$extensionChecked = \$request->has\(\'extension_complaint\'\);/', '', $content);
$content = preg_replace('/\s*if \(\$extensionChecked\) \{.*?\r?\n\s*\}/s', '', $content);
$content = preg_replace('/\s*\'extensionComplaints\' => \$extensionComplaints,/', '', $content);

// Fix trailing commas
$content = preg_replace('/,\s*\)/', ')', $content);

file_put_contents($path, $content);
echo "Controller cleaned.\n";
