
<?php
session_start();
require_once "../db.php";

// Check admin login
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

// Fetch all applicants
$sql = "SELECT
    registration_id,
    full_name,
    email,
    phone,
    dob,
    gender,
    address,
    city,
    state,
    qualification,
    specialization,
    college,
    graduation_year,
    experience,
    skills,
    preferred_job,
    expected_salary,
    created_at
    FROM applicants
    ORDER BY created_at DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Unable to generate applicant report.");
}

// Download CSV file
$filename = "CareerConnect_Applicants_" . date("Y-m-d") . ".csv";

header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=\"$filename\"");

// Open output stream
$output = fopen("php://output", "w");

// Add UTF-8 BOM for Excel compatibility
fwrite($output, "\xEF\xBB\xBF");

// Column headings
fputcsv($output, [
    "Registration ID",
    "Full Name",
    "Email",
    "Phone",
    "Date of Birth",
    "Gender",
    "Address",
    "City",
    "State",
    "Qualification",
    "Specialization",
    "College",
    "Graduation Year",
    "Experience",
    "Skills",
    "Preferred Job",
    "Expected Salary",
    "Registration Date"
]);

// Export applicant records
while ($row = $result->fetch_assoc()) {

    $safeRow = [];

    foreach ($row as $value) {
        $value = (string)($value ?? "");

        // Prevent spreadsheet formula execution
        if (preg_match('/^[\s]*[=+\-@]/', $value)) {
            $value = "'" . $value;
        }

        $safeRow[] = $value;
    }

    fputcsv($output, $safeRow);
}

fclose($output);
$result->free();
$conn->close();
exit;
?>
