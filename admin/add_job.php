
<?php
session_start();
require_once "../db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";
$error = "";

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

    if (
        $job_title === "" ||
        $company_name === "" ||
        $location === "" ||
        $job_type === ""
    ) {
        $error = "Please fill in all required fields.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO jobs
            (job_title, company_name, location, job_type, salary,
             qualification, experience, job_description, skills_required)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssssssss",
            $job_title,
            $company_name,
            $location,
            $job_type,
            $salary,
            $qualification,
            $experience,
            $job_description,
            $skills_required
        );

        if ($stmt->execute()) {
            $message = "Job vacancy added successfully!";
            $_POST = [];
        } else {
            $error = "Unable to add job vacancy. Please try again.";
        }

        $stmt->close();
    }
}

function oldValue($field) {
    return htmlspecialchars($_POST[$field] ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Job | CareerConnect</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6f9;
            color: #263445;
        }

        header {
            background: #102a43;
            color: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        header h2 {
            margin: 0;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            width: 90%;
            max-width: 850px;
            margin: 35px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        h1 {
            color: #102a43;
            margin-top: 0;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        label {
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
            font-family: Arial, sans-serif;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #16a085;
        }

        .required {
            color: #dc3545;
        }

        .submit-btn {
            background: #16a085;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }

        .submit-btn:hover {
            background: #117a65;
        }

        .message {
            background: #d1fae5;
            color: #065f46;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #16a085;
            text-decoration: none;
        }

        @media (max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .container {
                width: 95%;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>CareerConnect</h2>
    <a href="dashboard.php">← Admin Dashboard</a>
</header>

<div class="container">

    <h1>Add New Job Vacancy</h1>

    <p class="subtitle">
        Enter the job information to publish a new vacancy.
    </p>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-grid">

            <div class="form-group">
                <label>Job Title <span class="required">*</span></label>
                <input type="text" name="job_title"
                       value="<?php echo oldValue('job_title'); ?>" required>
            </div>

            <div class="form-group">
                <label>Company Name <span class="required">*</span></label>
                <input type="text" name="company_name"
                       value="<?php echo oldValue('company_name'); ?>" required>
            </div>

            <div class="form-group">
                <label>Location <span class="required">*</span></label>
                <input type="text" name="location"
                       value="<?php echo oldValue('location'); ?>" required>
            </div>

            <div class="form-group">
                <label>Job Type <span class="required">*</span></label>
                <select name="job_type" required>
                    <option value="">Select Job Type</option>
                    <?php
                    $types = ["Full Time", "Part Time", "Internship", "Remote", "Contract"];
                    foreach ($types as $type):
                    ?>
                        <option value="<?php echo $type; ?>"
                            <?php echo (($_POST["job_type"] ?? "") === $type) ? "selected" : ""; ?>>
                            <?php echo $type; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Salary</label>
                <input type="text" name="salary"
                       placeholder="Example: ₹3–5 LPA"
                       value="<?php echo oldValue('salary'); ?>">
            </div>

            <div class="form-group">
                <label>Required Qualification</label>
                <input type="text" name="qualification"
                       placeholder="Example: B.E. / B.Tech"
                       value="<?php echo oldValue('qualification'); ?>">
            </div>

            <div class="form-group">
                <label>Experience</label>
                <input type="text" name="experience"
                       placeholder="Example: Fresher / 2 Years"
                       value="<?php echo oldValue('experience'); ?>">
            </div>

            <div class="form-group">
                <label>Required Skills</label>
                <input type="text" name="skills_required"
                       placeholder="Example: PHP, MySQL, HTML"
                       value="<?php echo oldValue('skills_required'); ?>">
            </div>

            <div class="form-group full-width">
                <label>Job Description</label>
                <textarea name="job_description"
                          placeholder="Enter job responsibilities and other details"><?php echo oldValue('job_description'); ?></textarea>
            </div>

            <div class="form-group full-width">
                <button type="submit" class="submit-btn">
                    Add Job Vacancy
                </button>
            </div>

        </div>

    </form>

    <a href="dashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>

<?php
$conn->close();
?>
