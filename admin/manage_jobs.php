
<?php
session_start();
require_once "../db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

// Fetch all jobs
$result = $conn->query("SELECT * FROM jobs ORDER BY id DESC");

if (!$result) {
    die("Database error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Jobs | CareerConnect</title>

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

header {
    background: #102a43;
    color: white;
    padding: 22px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

header span {
    color: #16a085;
}

header a {
    background: #e74c3c;
    color: white;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 6px;
}

.container {
    width: 90%;
    max-width: 1200px;
    margin: 35px auto;
}

.heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.heading h1 {
    color: #102a43;
}

.btn {
    display: inline-block;
    padding: 11px 17px;
    background: #16a085;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 13px;
    margin: 3px;
}

.add-btn {
    background: #e67e22;
}

.edit-btn {
    background: #2980b9;
}

.delete-btn {
    background: #e74c3c;
}

.table-box {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 850px;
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

.empty {
    text-align: center;
    padding: 30px;
    color: #777;
}

footer {
    text-align: center;
    padding: 25px;
    color: #777;
}
</style>
</head>

<body>

<header>
    <h2>Career<span>Connect</span> Admin</h2>
    <a href="logout.php">Logout</a>
</header>

<div class="container">

    <div class="heading">
        <h1>Manage Job Vacancies</h1>

        <div>
            <a href="add_job.php" class="btn add-btn">
                + Add New Job
            </a>

            <a href="dashboard.php" class="btn">
                Back to Dashboard
            </a>
        </div>
    </div>

    <div class="table-box">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Job Title</th>
                    <th>Company</th>
                    <th>Location</th>
                    <th>Job Type</th>
                    <th>Salary</th>
                    <th>Experience</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($result->num_rows > 0): ?>

                <?php while ($job = $result->fetch_assoc()): ?>

                    <tr>

                        <td><?php echo (int)$job["id"]; ?></td>

                        <td><?php echo htmlspecialchars($job["job_title"]); ?></td>

                        <td><?php echo htmlspecialchars($job["company_name"]); ?></td>

                        <td><?php echo htmlspecialchars($job["location"]); ?></td>

                        <td><?php echo htmlspecialchars($job["job_type"]); ?></td>

                        <td><?php echo htmlspecialchars($job["salary"] ?? "Not specified"); ?></td>

                        <td><?php echo htmlspecialchars($job["experience"] ?? "Not specified"); ?></td>

                        <td>
                            <a
                                href="edit_job.php?id=<?php echo (int)$job["id"]; ?>"
                                class="btn edit-btn"
                            >Edit</a>

                            <a
                                href="delete_job.php?id=<?php echo (int)$job["id"]; ?>"
                                class="btn delete-btn"
                                onclick="return confirm('Are you sure you want to delete this job?');"
                            >Delete</a>
                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" class="empty">
                        No job vacancies added yet.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<footer>
    © 2026 CareerConnect. All Rights Reserved.
</footer>

</body>
</html>
