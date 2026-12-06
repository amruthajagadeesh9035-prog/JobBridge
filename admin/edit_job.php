
<?php
session_start();
require_once "../db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: manage_jobs.php");
    exit;
}

$error = "";
$success = "";

// Update job
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $job_title = trim($_POST["job_title"] ?? "");
    $company_name = trim($_POST["company_name"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $job_type = trim($_POST["job_type"] ?? "");
    $salary = trim($_POST["salary"] ?? "");
    $qualification = trim($_POST["qualification"] ?? "");
    $experience = trim($_POST["experience"] ?? "");
    $job_description = trim($_POST["job_description"] ?? "");
    $skills_required = trim($_POST["skills_required"] ?? "");

    if ($job_title === "" || $company_name === "" ||
        $location === "" || $job_type === "") {

        $error = "Please fill all required fields.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE jobs SET
                job_title = ?,
                company_name = ?,
                location = ?,
                job_type = ?,
                salary = ?,
                qualification = ?,
                experience = ?,
                job_description = ?,
                skills_required = ?
             WHERE id = ?"
        );

        if (!$stmt) {
            die("Database error: " . $conn->error);
        }

        $stmt->bind_param(
            "sssssssssi",
            $job_title,
            $company_name,
            $location,
            $job_type,
            $salary,
            $qualification,
            $experience,
            $job_description,
            $skills_required,
            $id
        );

        if ($stmt->execute()) {
            $success = "Job vacancy updated successfully!";
        } else {
            $error = "Unable to update job vacancy.";
        }

        $stmt->close();
    }
}

// Fetch job details
$stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$job = $result->fetch_assoc();
$stmt->close();

if (!$job) {
    die("Job vacancy not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Job | CareerConnect</title>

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
    padding: 30px 15px;
    color: #263238;
}

.container {
    max-width: 800px;
    margin: auto;
    background: white;
    padding: 35px;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

h1 {
    text-align: center;
    color: #102a43;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    font-weight: 500;
    margin-bottom: 7px;
    color: #333;
}

input, select, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
    font-size: 14px;
    outline: none;
}

input:focus, select:focus, textarea:focus {
    border-color: #16a085;
}

textarea {
    min-height: 110px;
    resize: vertical;
}

button, .back-btn {
    display: inline-block;
    padding: 13px 22px;
    border: none;
    border-radius: 7px;
    background: #16a085;
    color: white;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    margin: 5px;
}

.back-btn {
    background: #102a43;
}

.error {
    padding: 12px;
    background: #ffe8e8;
    color: #b42318;
    margin-bottom: 18px;
    border-radius: 7px;
}

.success {
    padding: 12px;
    background: #d4edda;
    color: #155724;
    margin-bottom: 18px;
    border-radius: 7px;
}

.actions {
    text-align: center;
    margin-top: 25px;
}

@media(max-width: 600px) {
    .container {
        padding: 22px;
    }
}
</style>
</head>

<body>

<div class="container">

    <h1>Edit Job Vacancy</h1>

    <?php if ($error !== ""): ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($success !== ""): ?>
        <div class="success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Job Title *</label>
            <input type="text" name="job_title"
                value="<?php echo htmlspecialchars($job["job_title"]); ?>" required>
        </div>

        <div class="form-group">
            <label>Company Name *</label>
            <input type="text" name="company_name"
                value="<?php echo htmlspecialchars($job["company_name"]); ?>" required>
        </div>

        <div class="form-group">
            <label>Location *</label>
            <input type="text" name="location"
                value="<?php echo htmlspecialchars($job["location"]); ?>" required>
        </div>

        <div class="form-group">
            <label>Job Type *</label>
            <select name="job_type" required>
                <?php
                $types = ["Full Time", "Part Time", "Internship", "Remote", "Contract"];
                foreach ($types as $type):
                ?>
                    <option value="<?php echo htmlspecialchars($type); ?>"
                        <?php echo ($job["job_type"] === $type) ? "selected" : ""; ?>>
                        <?php echo htmlspecialchars($type); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Salary</label>
            <input type="text" name="salary"
                value="<?php echo htmlspecialchars($job["salary"] ?? ""); ?>">
        </div>

        <div class="form-group">
            <label>Qualification</label>
            <input type="text" name="qualification"
                value="<?php echo htmlspecialchars($job["qualification"] ?? ""); ?>">
        </div>

        <div class="form-group">
            <label>Experience</label>
            <input type="text" name="experience"
                value="<?php echo htmlspecialchars($job["experience"] ?? ""); ?>">
        </div>

        <div class="form-group">
            <label>Required Skills</label>
            <textarea name="skills_required"><?php echo htmlspecialchars($job["skills_required"] ?? ""); ?></textarea>
        </div>

        <div class="form-group">
            <label>Job Description</label>
            <textarea name="job_description"><?php echo htmlspecialchars($job["job_description"] ?? ""); ?></textarea>
        </div>

        <div class="actions">
            <button type="submit">Update Job Vacancy</button>

            <a href="manage_jobs.php" class="back-btn">
                Back to Manage Jobs
            </a>
        </div>

    </form>

</div>

</body>
</html>
