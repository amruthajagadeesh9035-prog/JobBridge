
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../db.php";

// Check admin login
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

$adminName = $_SESSION["admin_username"] ?? "Admin";
$search = trim($_GET["search"] ?? "");

// CSV Export
if (isset($_GET["export"]) && $_GET["export"] === "csv") {

    if ($search !== "") {
        $stmt = $conn->prepare(
            "SELECT registration_id, full_name, email, phone,
                    dob, gender, address, city
             FROM applicants
             WHERE full_name LIKE ?
             ORDER BY id DESC"
        );

        $term = "%" . $search . "%";
        $stmt->bind_param("s", $term);
        $stmt->execute();
        $result = $stmt->get_result();

    } else {
        $result = $conn->query(
            "SELECT registration_id, full_name, email, phone,
                    dob, gender, address, city
             FROM applicants ORDER BY id DESC"
        );
    }

    header("Content-Type: text/csv; charset=utf-8");
    header("Content-Disposition: attachment; filename=careerconnect_applicants.csv");

    $output = fopen("php://output", "w");

    fputcsv($output, [
        "Registration ID", "Full Name", "Email", "Phone",
        "Date of Birth", "Gender", "Address", "City"
    ]);

    while ($row = $result->fetch_assoc()) {
        $values = [
            $row["registration_id"],
            $row["full_name"],
            $row["email"],
            $row["phone"],
            $row["dob"],
            $row["gender"],
            $row["address"],
            $row["city"]
        ];

        foreach ($values as &$value) {
            $value = (string)($value ?? "");
            if (preg_match('/^[\s]*[=+\-@]/', $value)) {
                $value = "'" . $value;
            }
        }
        unset($value);

        fputcsv($output, $values);
    }

    fclose($output);
    exit;
}

// Total applicants
$totalResult = $conn->query(
    "SELECT COUNT(*) AS total FROM applicants"
);

$totalApplicants = $totalResult
    ? (int)$totalResult->fetch_assoc()["total"]
    : 0;

// Total jobs
$jobsResult = $conn->query(
    "SELECT COUNT(*) AS total FROM jobs"
);

$totalJobs = $jobsResult
    ? (int)$jobsResult->fetch_assoc()["total"]
    : 0;

// Total applications
$applicationsResult = $conn->query(
    "SELECT COUNT(*) AS total FROM job_applications"
);

$totalApplications = $applicationsResult
    ? (int)$applicationsResult->fetch_assoc()["total"]
    : 0;

// Fetch applicants
if ($search !== "") {

    $stmt = $conn->prepare(
        "SELECT id, registration_id, full_name, email, phone,
                dob, gender, address, city
         FROM applicants
         WHERE full_name LIKE ?
         ORDER BY id DESC"
    );

    $term = "%" . $search . "%";
    $stmt->bind_param("s", $term);
    $stmt->execute();
    $applicants = $stmt->get_result();

} else {

    $applicants = $conn->query(
        "SELECT id, registration_id, full_name, email, phone,
                dob, gender, address, city
         FROM applicants
         ORDER BY id DESC"
    );
}

if (!$applicants) {
    error_log("Dashboard query failed: " . $conn->error);
    http_response_code(500);
    exit("Unable to load applicants.");
}

function h($value) {
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | CareerConnect</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f3f6f9;
    color: #263445;
}

/* Header */
header {
    background: #102a43;
    color: white;
    padding: 18px 4%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.12);
}

.logo {
    font-size: 24px;
    font-weight: bold;
}

.logo span {
    color: #20c997;
}

.nav-links {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 8px;
}

.nav-links a {
    color: white;
    text-decoration: none;
    padding: 9px 11px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    transition: 0.3s;
}

.nav-links a:hover,
.nav-links a.active {
    background: #16a085;
}

.nav-links .logout {
    background: #e74c3c;
}

.nav-links .logout:hover {
    background: #c0392b;
}

/* Main */
.container {
    max-width: 1300px;
    margin: 35px auto;
    padding: 0 22px;
}

.welcome {
    margin-bottom: 28px;
}

.welcome h1 {
    font-size: 29px;
    margin-bottom: 8px;
    color: #102a43;
}

.welcome p {
    color: #64748b;
}

/* Statistics */
.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 20px;
    margin-bottom: 32px;
}

.stat-card {
    background: white;
    padding: 24px;
    border-radius: 13px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    border-left: 5px solid #16a085;
}

.stat-card h3 {
    font-size: 15px;
    color: #64748b;
    margin-bottom: 13px;
}

.stat-card p {
    font-size: 34px;
    font-weight: bold;
    color: #16a085;
}

/* Quick links */
.quick-links {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 18px;
    margin-bottom: 32px;
}

.quick-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    text-decoration: none;
    color: #102a43;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    border-bottom: 4px solid #16a085;
    transition: 0.3s;
}

.quick-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 7px 18px rgba(0,0,0,0.1);
}

.quick-card h3 {
    margin-bottom: 8px;
    color: #102a43;
}

.quick-card p {
    color: #64748b;
    font-size: 13px;
}

/* Applicant section */
.applicant-section {
    background: white;
    padding: 25px;
    border-radius: 13px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 22px;
}

.section-heading h2 {
    color: #102a43;
    font-size: 22px;
}

/* Search */
.toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 22px;
}

.search-box {
    display: flex;
    flex: 1;
    min-width: 230px;
    gap: 8px;
}

.search-box input {
    flex: 1;
    padding: 12px;
    border: 1px solid #dce3ea;
    border-radius: 7px;
    outline: none;
    font-size: 14px;
}

.search-box input:focus {
    border-color: #16a085;
}

.btn {
    border: none;
    padding: 12px 18px;
    border-radius: 7px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
}

.search-btn {
    background: #16a085;
    color: white;
}

.export-btn {
    background: #102a43;
    color: white;
}

.reset-btn {
    background: #e9eef3;
    color: #263445;
}

/* Table */
.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

th, td {
    padding: 15px 13px;
    text-align: left;
    border-bottom: 1px solid #e8edf2;
    font-size: 14px;
}

th {
    background: #102a43;
    color: white;
}

tbody tr:hover {
    background: #f1faf8;
}

.view-btn {
    background: #e0f5ef;
    color: #117a65;
    border: none;
    padding: 8px 12px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: 600;
}

.details-row {
    display: none;
    background: #f7fbfa;
}

.details-row td {
    padding: 18px;
    line-height: 1.9;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #64748b;
}

footer {
    text-align: center;
    padding: 25px;
    color: #64748b;
    margin-top: 25px;
}

@media(max-width: 700px) {
    header {
        padding: 18px;
    }

    .nav-links {
        justify-content: flex-start;
    }

    .container {
        padding: 0 13px;
    }

    .welcome h1 {
        font-size: 24px;
    }

    .applicant-section {
        padding: 16px;
    }

    .search-box {
        min-width: 100%;
    }
}
</style>
</head>

<body>

<header>

    <div class="logo">
        Career<span>Connect</span> Admin
    </div>

    <nav class="nav-links">
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="add_job.php">Add Job</a>
        <a href="manage_jobs.php">Manage Jobs</a>
        <a href="view_applications.php">View Applications</a>
        <a href="search_applicant.php">Search Applicants</a>
        <a href="applicant_details.php">Applicant Details</a>
        <a href="export_applicants.php">Export Applicants</a>
        <a href="logout.php" class="logout">Logout</a>
    </nav>

</header>

<div class="container">

    <div class="welcome">
        <h1>Welcome, <?= h($adminName) ?>!</h1>
        <p>Manage jobs, applications and registered applicants from one place.</p>
    </div>

    <!-- Statistics -->
    <div class="stats">

        <div class="stat-card">
            <h3>Total Applicants</h3>
            <p><?= $totalApplicants ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Jobs</h3>
            <p><?= $totalJobs ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Applications</h3>
            <p><?= $totalApplications ?></p>
        </div>

    </div>

    <!-- Quick Access -->
    <div class="quick-links">

        <a href="add_job.php" class="quick-card">
            <h3>+ Add New Job</h3>
            <p>Create and publish a new job opportunity.</p>
        </a>

        <a href="manage_jobs.php" class="quick-card">
            <h3>Manage Jobs</h3>
            <p>Edit, update and delete existing jobs.</p>
        </a>

        <a href="view_applications.php" class="quick-card">
            <h3>View Applications</h3>
            <p>Review applications submitted by candidates.</p>
        </a>

        <a href="search_applicant.php" class="quick-card">
            <h3>Search Applicants</h3>
            <p>Find registered applicants easily.</p>
        </a>

    </div>

    <!-- Applicants -->
    <section class="applicant-section">

        <div class="section-heading">
            <h2>Registered Applicants</h2>
        </div>

        <div class="toolbar">

            <form method="GET" class="search-box">

                <input
                    type="text"
                    name="search"
                    placeholder="Search applicant by name..."
                    value="<?= h($search) ?>"
                >

                <button type="submit" class="btn search-btn">
                    Search
                </button>

            </form>

            <a
                class="btn export-btn"
                href="?<?= $search !== "" ? "search=" . urlencode($search) . "&" : "" ?>export=csv"
            >
                Download CSV
            </a>

            <?php if ($search !== ""): ?>
                <a href="dashboard.php" class="btn reset-btn">
                    Clear Search
                </a>
            <?php endif; ?>

        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Registration ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($applicants->num_rows > 0): ?>

                    <?php while ($row = $applicants->fetch_assoc()): ?>

                        <tr>
                            <td><?= h($row["registration_id"]) ?></td>
                            <td><?= h($row["full_name"]) ?></td>
                            <td><?= h($row["email"]) ?></td>
                            <td><?= h($row["phone"]) ?></td>
                            <td><?= h($row["city"]) ?></td>

                            <td>
                                <button
                                    type="button"
                                    class="view-btn"
                                    onclick="toggleDetails(<?= (int)$row['id'] ?>)"
                                >
                                    View Details
                                </button>
                            </td>
                        </tr>

                        <tr
                            id="details-<?= (int)$row['id'] ?>"
                            class="details-row"
                        >
                            <td colspan="6">

                                <strong>Registration ID:</strong>
                                <?= h($row["registration_id"]) ?><br>

                                <strong>Full Name:</strong>
                                <?= h($row["full_name"]) ?><br>

                                <strong>Email:</strong>
                                <?= h($row["email"]) ?><br>

                                <strong>Phone:</strong>
                                <?= h($row["phone"]) ?><br>

                                <strong>Date of Birth:</strong>
                                <?= h($row["dob"]) ?><br>

                                <strong>Gender:</strong>
                                <?= h($row["gender"]) ?><br>

                                <strong>Address:</strong>
                                <?= h($row["address"]) ?><br>

                                <strong>City:</strong>
                                <?= h($row["city"]) ?>

                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty">
                            No applicants found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>

<footer>
    &copy; 2026 CareerConnect. All Rights Reserved.
</footer>

<script>
function toggleDetails(id) {

    const row = document.getElementById("details-" + id);

    if (row) {
        row.style.display =
            row.style.display === "table-row"
                ? "none"
                : "table-row";
    }
}
</script>

</body>
</html>
