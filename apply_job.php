
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/db.php";

$job_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$job_id || $job_id <= 0) {
    die("Invalid job selected.");
}

// Fetch job details
$stmt = $conn->prepare(
    "SELECT * FROM jobs WHERE id = ? LIMIT 1"
);
$stmt->bind_param("i", $job_id);
$stmt->execute();

$job = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$job) {
    die("Job vacancy not found.");
}

$message = "";
$message_type = "";

$applicant_id = isset($_SESSION["applicant_id"])
    ? (int)$_SESSION["applicant_id"]
    : 0;

// Process application
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Use logged-in applicant if available
    if ($applicant_id <= 0) {

        $registration_id = trim($_POST["registration_id"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if ($registration_id === "" || $email === "") {

            $message = "Please enter your Registration ID and email.";
            $message_type = "error";

        } else {

            // Verify applicant
            $stmt = $conn->prepare(
                "SELECT id FROM applicants
                 WHERE registration_id = ? AND email = ?
                 LIMIT 1"
            );

            $stmt->bind_param("ss", $registration_id, $email);
            $stmt->execute();

            $applicant = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$applicant) {
                $message = "Applicant not found. Please check your details.";
                $message_type = "error";
            } else {
                $applicant_id = (int)$applicant["id"];
            }
        }
    }

    if ($applicant_id > 0 && $message_type !== "error") {

        // Check if already applied
        $stmt = $conn->prepare(
            "SELECT id FROM job_applications
             WHERE applicant_id = ? AND job_id = ?
             LIMIT 1"
        );

        $stmt->bind_param("ii", $applicant_id, $job_id);
        $stmt->execute();

        $existing = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($existing) {

            $message = "You have already applied for this job.";
            $message_type = "error";

        } else {

            // Insert new application
            $stmt = $conn->prepare(
                "INSERT INTO job_applications
                 (applicant_id, job_id, application_status)
                 VALUES (?, ?, 'Pending')"
            );

            $stmt->bind_param("ii", $applicant_id, $job_id);

            try {

                $stmt->execute();

                $message = "Your job application has been submitted successfully!";
                $message_type = "success";

            } catch (mysqli_sql_exception $e) {

                if ($e->getCode() === 1062) {
                    $message = "You have already applied for this job.";
                } else {
                    error_log("Job application error: " . $e->getMessage());
                    $message = "Unable to submit your application. Please try again.";
                }

                $message_type = "error";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Apply for Job | CareerConnect</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f7f8;
            margin: 0;
        }

        .apply-container {
            max-width: 550px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h2 {
            color: #123b46;
            text-align: center;
        }

        .job-info {
            background: #eaf5f3;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 13px;
            border: none;
            border-radius: 6px;
            background: #16a085;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #117a65;
        }

        .message {
            padding: 12px;
            border-radius: 6px;
            margin: 15px 0;
            text-align: center;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #117a65;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="apply-container">

    <h2>Apply for Job</h2>

    <div class="job-info">

        <h3>
            <?= htmlspecialchars($job["job_title"]) ?>
        </h3>

        <p>
            <strong>Company:</strong>
            <?= htmlspecialchars($job["company_name"]) ?>
        </p>

        <p>
            <strong>Location:</strong>
            <?= htmlspecialchars($job["location"]) ?>
        </p>

    </div>

    <?php if ($message !== ""): ?>

        <div class="message <?= htmlspecialchars($message_type) ?>">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>

    <?php if ($message_type !== "success" && !$applicant_id): ?>

        <form method="POST" action="apply_job.php?id=<?= $job_id ?>">

            <label for="registration_id">Registration ID</label>

            <input
                type="text"
                id="registration_id"
                name="registration_id"
                placeholder="Enter your Registration ID"
                value="<?= htmlspecialchars($_POST["registration_id"] ?? "") ?>"
                required
            >

            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your registered email"
                value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                required
            >

            <button type="submit">
                Submit Application
            </button>

        </form>

    <?php elseif ($message_type !== "success" && $applicant_id): ?>

        <form method="POST" action="apply_job.php?id=<?= $job_id ?>">
            <button type="submit">Submit Application</button>
        </form>

    <?php endif; ?>

    <a class="back-link" href="jobs.php">
        Back to Jobs
    </a>

</div>

</body>
</html>
