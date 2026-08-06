import re

path = r"c:\xampp\htdocs\Municipal_Committee_Sehwan_CMS\app\Http\Controllers\ComplaintController.php"

with open(path, 'r', encoding='utf-8') as f:
    content = f.read()

# Remove use App\Models\ExtensionComplaint;
content = re.sub(r'use App\\Models\\ExtensionComplaint;\n', '', content)

# Remove extension variables
content = re.sub(r'\s*// Extension Complaints\s*\$extensionCount = ExtensionComplaint::[^;]+;', '', content)
content = re.sub(r'\s*\$extensionCount = ExtensionComplaint::[^;]+;', '', content)
content = re.sub(r'\s*\$extTotal = ExtensionComplaint::[^;]+;', '', content)

content = re.sub(r'\s*\$extByDistrict = ExtensionComplaint::[^;]+;\n\s*->groupBy\(\'district\'\)\n\s*->get\(\);', '', content, flags=re.MULTILINE)
content = re.sub(r'\s*\$extByDistrict = ExtensionComplaint::[^{}]+->get\(\);', '', content)

content = re.sub(r'\s*\'extension_count\' => ExtensionComplaint::[^;]+,', '', content)

# Remove from compact arrays
content = re.sub(r'\s*\'extensionCount\',', '', content)
content = re.sub(r'\s*\'extByDistrict\'', '', content) # Might leave trailing commas, handled next
content = re.sub(r'\s*\'extTotal\' => \$extTotal,', '', content)
content = re.sub(r'\s*\'extByDistrict\' => \$extByDistrict,', '', content)

# Remove extensionByAgent method
content = re.sub(r'\s*public function extensionByAgent.*?\{.*?return view\(\'agent\.extensionByAgent\', compact\(\'complaints\'\)\);\n\s*\}', '', content, flags=re.DOTALL)

# Remove from search_complaints_by_date
content = re.sub(r'\s*\$extensionComplaints = collect\(\);', '', content)
content = re.sub(r'\s*// ----------------- Extension Complaint Search -----------------.*?\$extensionComplaints = \$query->get\(\);\n\s*\}', '', content, flags=re.DOTALL)
content = re.sub(r', \'extensionComplaints\'', '', content)
content = re.sub(r'\'extensionComplaints\', ', '', content)

# Remove from search_complaints_by_filters
content = re.sub(r'\s*if \(\$request->has\(\'extension_complaint\'\)\) \{.*?\$extensionComplaints = \$query->get\(\);\n\s*\}', '', content, flags=re.DOTALL)

# Remove from search_complaints_by_districts
content = re.sub(r'\s*\$extensionChecked = \$request->has\(\'extension_complaint\'\);', '', content)
content = re.sub(r'\s*if \(\$extensionChecked\) \{.*?\n\s*\}', '', content, flags=re.DOTALL)
content = re.sub(r'\s*\'extensionComplaints\' => \$extensionComplaints,', '', content)


# Fix some comma trailing issues in arrays
content = re.sub(r',\n\s*\)', '\n)', content)
content = re.sub(r',\s*\)', ')', content)
content = re.sub(r'compact\(\s*\'bhcByDistrict\'\s*\)', "compact('bhcByDistrict')", content)


with open(path, 'w', encoding='utf-8') as f:
    f.write(content)

print("Controller cleaned.")
