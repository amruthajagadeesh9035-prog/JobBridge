
<?php
session_start();
require_once "../db.php";

// Check admin login
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

// Total applicants
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM applicants");
$totalApplicants = $totalResult->fetch_assoc()["total"];

// Fresher applicants
$fresherResult = $conn->query(
    "SELECT COUNT(*) AS total FROM applicants WHERE experience LIKE '%Fresher%'"
);
$freshers = $fresherResult->fetch_assoc()["total"];

// Experienced applicants
$experiencedResult = $conn->query(
    "SELECT COUNT(*) AS total FROM applicants WHERE experience NOT LIKE '%Fresher%' AND experience != ''"
);
$experienced = $experiencedResult->fetch_assoc()["total"];

// Fetch applicants
$applicants = $conn->query(
    "SELECT id, registration_id, full_name, email, phone,
            qualification, preferred_job, experience
     FROM applicants
     ORDER BY id DESC"
);

$message = $_GET["message"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | CareerConnect</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #f3f6f8;
    color: #263238;
}

.header {
    background: #102a43;
    color: white;
    padding: 22px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.header h2 span {
    color: #16a085;
}

.header a {
    color: white;
    text-decoration: none;
    background: #e74c3c;
    padding: 10px 20px;
    border-radius: 7px;
}

.container {
    width: 90%;
    max-width: 1250px;
    margin: 35px auto;
}

.welcome {
    margin-bottom: 25px;
}

.welcome h1 {
    color: #102a43;
    font-size: 27px;
}

.welcome p {
    color: #777;
    margin-top: 5px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
}

.stat-card h3 {
    font-size: 15px;
    color: #777;
    font-weight: 500;
}

.stat-card p {
    font-size: 30px;
    color: #16a085;
    font-weight: 700;
    margin-top: 10px;
}

.action-section {
    background: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 30px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.action-section h2 {
    color: #102a43;
    margin-bottom: 20px;
}

.action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.action-btn {
    display: inline-block;
    padding: 13px 22px;
    background: #16a085;
    color: white;
    text-decoration: none;
    border-radius: 7px;
    font-size: 14px;
    font-weight: 600;
    transition: 0.3s;
}

.action-btn:hover {
    background: #117864;
    transform: translateY(-2px);
}

.add-job-btn {
    background: #e67e22;
}

.add-job-btn:hover {
    background: #ca6f1e;
}

.table-section {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 20px;
}

.table-heading h2 {
    color: #102a43;
}

.search-box {
    padding: 11px 15px;
    width: 280px;
    max-width: 100%;
    border: 1px solid #ddd;
    border-radius: 7px;
    outline: none;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 950px;
    border-collapse: collapse;
}

th, td {
    padding: 16px 14px;
    text-align: left;
    border-bottom: 1px solid #eee;
    font-size: 13px;
    vertical-align: middle;
}

th {
    background: #102a43;
    color: white;
}

tr:hover {
    background: #f7fbfa;
}

.view-btn, .delete-btn {
    display: inline-block;
    padding: 9px 13px;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 12px;
    margin: 3px;
    white-space: nowrap;
}

.view-btn {
    background: #16a085;
}

.delete-btn {
    background: #e74c3c;
}

.success-message {
    background: #d4edda;
    color: #155724;
    padding: 14px;
    border-radius: 7px;
    margin-bottom: 20px;
}

.empty-message {
    text-align: center;
    padding: 25px;
    color: #777;
}

footer {
    text-align: center;
    padding: 25px;
    color: #777;
}

@media(max-width: 600px) {
    .container {
        width: 94%;
    }

    .header {
        padding: 18px 4%;
    }

    .table-section, .action-section {
        padding: 17px;
    }
}
</style>
</head>

<body>

<header class="header">
    <h2>Career<span>Connect</span> Admin</h2>

    <a href="logout.php">Logout</a>
</header>

<div class="container">

    <div class="welcome">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>!</h1>
        <p>Manage applicants and job vacancies from your dashboard.</p>
    </div>

    <?php if ($message === "deleted"): ?>
        <div class="success-message">
            Applicant deleted successfully!
        </div>
    <?php endif; ?>

    <!-- Dashboard Statistics -->
    <div class="stats">

        <div class="stat-card">
            <h3>Total Applicants</h3>
            <p><?php echo $totalApplicants; ?></p>
        </div>

        <div class="stat-card">
            <h3>Freshers</h3>
            <p><?php echo $freshers; ?></p>
        </div>

        <div class="stat-card">
            <h3>Experienced Applicants</h3>
            <p><?php echo $experienced; ?></p>
        </div>

    </div>

    <!-- Dashboard Actions -->
    <div class="action-section">

        <h2>Quick Actions</h2>

        <div class="action-buttons">

            <a href="add_job.php" class="action-btn add-job-btn">
                + Add Job Vacancy
            </a>

            <a href="search_applicant.php" class="action-btn">
                Search Applicants
            </a>

            <a href="export_applicants.php" class="action-btn">
                Download Applicant Report
            </a>
            <a href="manage_jobs.php" class="action-btn">
    Manage Jobs
</a>
<a href="view_applications.php" class="action-btn">
    View Job Applications
</a>
        </div>

    </div>

    <!-- Applicant Table -->
    <div class="table-section">

        <div class="table-heading">
            <h2>Registered Applicants</h2>

            <input
                type="text"
                id="searchInput"
                class="search-box"
                placeholder="Search applicants..."
                onkeyup="searchApplicants()"
            >
        </div>

        <div class="table-wrapper">

            <table id="applicantTable">

                <thead>
                    <tr>
                        <th>Registration ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Qualification</th>
                        <th>Preferred Job</th>
                        <th>Experience</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($applicants && $applicants->num_rows > 0): ?>

                    <?php while ($row = $applicants->fetch_assoc()): ?>

                        <tr>

                            <td><?php echo htmlspecialchars($row["registration_id"]); ?></td>

                            <td><?php echo htmlspecialchars($row["full_name"]); ?></td>

                            <td><?php echo htmlspecialchars($row["email"]); ?></td>

                            <td><?php echo htmlspecialchars($row["phone"]); ?></td>

                            <td><?php echo htmlspecialchars($row["qualification"] ?? ""); ?></td>

                            <td><?php echo htmlspecialchars($row["preferred_job"] ?? ""); ?></td>

                            <td><?php echo htmlspecialchars($row["experience"] ?? ""); ?></td>

                            <td>
                                <a
                                    href="applicant_details.php?id=<?php echo (int)$row["id"]; ?>"
                                    class="view-btn"
                                >View</a>

                                <a
                                    href="delete_applicant.php?id=<?php echo (int)$row["id"]; ?>"
                                    class="delete-btn"
                                    onclick="return confirm('Are you sure you want to delete this applicant?');"
                                >Delete</a>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="empty-message">
                            No applicants registered yet.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<footer>
    © 2026 CareerConnect. All Rights Reserved.
</footer>

<script>
function searchApplicants() {
    let input = document.getElementById("searchInput");
    let filter = input.value.toLowerCase();

    let table = document.getElementById("applicantTable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let text = rows[i].textContent.toLowerCase();

        rows[i].style.display =
            text.includes(filter) ? "" : "none";
    }
}
</script>

</body>
</html>
