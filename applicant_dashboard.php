
<?php
session_start();
require_once "db.php";

// Check applicant login
if (empty($_SESSION["applicant_id"])) {
    header("Location: login.php");
    exit;
}

$applicant_id = (int) $_SESSION["applicant_id"];

// Fetch applicant profile
$stmt = $conn->prepare(
    "SELECT * FROM applicants WHERE id = ? LIMIT 1"
);
$stmt->bind_param("i", $applicant_id);
$stmt->execute();
$applicant = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$applicant) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

// Fetch available jobs
$jobs = $conn->query(
    "SELECT id, job_title, company_name, location,
            job_type, salary, qualification, experience
     FROM jobs
     ORDER BY id DESC"
);

// Fetch applicant's applications
$stmt = $conn->prepare(
    "SELECT ja.id AS application_id,
            ja.application_status,
            ja.applied_at,
            j.job_title,
            j.company_name,
            j.location,
            j.job_type
     FROM job_applications ja
     INNER JOIN jobs j ON ja.job_id = j.id
     WHERE ja.applicant_id = ?
     ORDER BY ja.applied_at DESC"
);
$stmt->bind_param("i", $applicant_id);
$stmt->execute();
$applications = $stmt->get_result();

$total_applications = $applications->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Applicant Dashboard | CareerConnect</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f7f8;
    color: #263746;
}

.navbar {
    background: #123b46;
    color: white;
    padding: 18px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.navbar h2 {
    margin: 0;
}

.navbar span {
    color: #38d9c5;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 22px;
    flex-wrap: wrap;
}

.nav-links a {
    color: white;
    text-decoration: none;
}

.nav-links a:hover {
    color: #38d9c5;
}

.logout {
    background: #e74c3c;
    padding: 10px 17px;
    border-radius: 6px;
}

.container {
    width: 90%;
    max-width: 1200px;
    margin: 35px auto;
}

.welcome {
    background: linear-gradient(120deg, #123b46, #168f83);
    color: white;
    padding: 30px;
    border-radius: 12px;
    margin-bottom: 25px;
}

.welcome h1 {
    margin-top: 0;
}

.summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.summary-card {
    background: white;
    padding: 23px;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.summary-card h3 {
    color: #168f83;
    margin-top: 0;
}

.section {
    background: white;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.section h2 {
    color: #123b46;
    margin-top: 0;
}

.profile-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 18px;
}

.profile-item {
    padding: 12px;
    background: #f3f7f8;
    border-radius: 7px;
}

.profile-item strong {
    display: block;
    color: #168f83;
    margin-bottom: 6px;
}

.job-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.job-card {
    border: 1px solid #e1e8e8;
    padding: 20px;
    border-radius: 9px;
}

.job-card h3 {
    color: #123b46;
}

.apply-btn {
    display: inline-block;
    background: #16a085;
    color: white;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 6px;
    margin-top: 10px;
}

.apply-btn:hover {
    background: #117a65;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #e5eaea;
    text-align: left;
}

th {
    background: #eaf5f3;
    color: #123b46;
}

.status {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 13px;
    background: #fff3cd;
    color: #856404;
}

.status.shortlisted {
    background: #d1ecf1;
    color: #0c5460;
}

.status.selected {
    background: #d4edda;
    color: #155724;
}

.status.rejected {
    background: #f8d7da;
    color: #721c24;
}

.empty {
    text-align: center;
    color: #777;
    padding: 20px;
}

footer {
    background: #123b46;
    color: white;
    text-align: center;
    padding: 18px;
    margin-top: 35px;
}

@media(max-width: 600px) {
    .navbar {
        flex-direction: column;
        align-items: flex-start;
    }

    .container {
        width: 94%;
    }
}
</style>
</head>

<body>

<header class="navbar">
    <h2>Career<span>Connect</span></h2>

    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="#profile">My Profile</a>
        <a href="#available-jobs">Available Jobs</a>
        <a href="#applications">My Applications</a>
        <a href="logout.php" class="logout">Logout</a>
    </nav>
</header>

<main class="container">

    <section class="welcome">
        <h1>Welcome, <?php echo htmlspecialchars($applicant["full_name"]); ?>!</h1>
        <p>Manage your profile, explore job opportunities and track your applications.</p>
        <p>
            <strong>Registration ID:</strong>
            <?php echo htmlspecialchars($applicant["registration_id"]); ?>
        </p>
    </section>

    <section class="summary">
        <div class="summary-card">
            <h3>My Applications</h3>
            <h2><?php echo $total_applications; ?></h2>
            <p>Total submitted applications</p>
        </div>

        <div class="summary-card">
            <h3>Available Jobs</h3>
            <h2><?php echo $jobs->num_rows; ?></h2>
            <p>Job opportunities listed</p>
        </div>
    </section>

    <section class="section" id="profile">
        <h2>My Personal Profile</h2>

        <div class="profile-grid">
            <?php
            $profile_fields = [
                "Full Name" => "full_name",
                "Registration ID" => "registration_id",
                "Email" => "email",
                "Phone" => "phone",
                "Date of Birth" => "dob",
                "Gender" => "gender",
                "Address" => "address",
                "City" => "city",
                "State" => "state",
                "Qualification" => "qualification",
                "Specialization" => "specialization",
                "College" => "college",
                "Graduation Year" => "graduation_year",
                "Experience" => "experience",
                "Skills" => "skills",
                "Preferred Job" => "preferred_job"
            ];

            foreach ($profile_fields as $label => $field):
            ?>
                <div class="profile-item">
                    <strong><?php echo htmlspecialchars($label); ?></strong>
                    <?php
                    echo htmlspecialchars(
                        (string)($applicant[$field] ?? "Not provided")
                    );
                    ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section" id="available-jobs">
        <h2>Available Jobs</h2>

        <div class="job-grid">
            <?php if ($jobs && $jobs->num_rows > 0): ?>

                <?php while ($job = $jobs->fetch_assoc()): ?>
                    <div class="job-card">
                        <h3><?php echo htmlspecialchars($job["job_title"]); ?></h3>

                        <p><strong>Company:</strong>
                            <?php echo htmlspecialchars($job["company_name"]); ?>
                        </p>

                        <p><strong>Location:</strong>
                            <?php echo htmlspecialchars($job["location"]); ?>
                        </p>

                        <p><strong>Job Type:</strong>
                            <?php echo htmlspecialchars($job["job_type"]); ?>
                        </p>

                        <p><strong>Salary:</strong>
                            <?php echo htmlspecialchars($job["salary"] ?? "Not specified"); ?>
                        </p>

                        <p><strong>Qualification:</strong>
                            <?php echo htmlspecialchars($job["qualification"] ?? "Not specified"); ?>
                        </p>

                        <a class="apply-btn"
                           href="apply_job.php?id=<?php echo (int)$job["id"]; ?>">
                            Apply Now
                        </a>
                    </div>
                <?php endwhile; ?>

            <?php else: ?>
                <p class="empty">No jobs are currently available.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="section" id="applications">
        <h2>My Applied Jobs & Application Status</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Location</th>
                        <th>Applied Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($total_applications > 0): ?>

                    <?php while ($application = $applications->fetch_assoc()): ?>

                        <?php
                        $status = $application["application_status"] ?? "Pending";
                        $status_class = strtolower($status);

                        if (!in_array(
                            $status_class,
                            ["pending", "shortlisted", "rejected", "selected"],
                            true
                        )) {
                            $status_class = "";
                        }
                        ?>

                        <tr>
                            <td><?php echo htmlspecialchars($application["job_title"]); ?></td>
                            <td><?php echo htmlspecialchars($application["company_name"]); ?></td>
                            <td><?php echo htmlspecialchars($application["location"]); ?></td>
                            <td><?php echo htmlspecialchars($application["applied_at"]); ?></td>
                            <td>
                                <span class="status <?php echo htmlspecialchars($status_class); ?>">
                                    <?php echo htmlspecialchars($status); ?>
                                </span>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty">
                            You have not applied for any jobs yet.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<footer>
    <p>© 2026 CareerConnect. All Rights Reserved.</p>
</footer>

</body>
</html>

<?php
$stmt->close();
?>
