
<?php
session_start();
require_once "../db.php";

// Check admin login
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

// Get applicant ID
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: dashboard.php");
    exit;
}

// Fetch applicant details
$stmt = $conn->prepare("SELECT * FROM applicants WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$applicant = $result->fetch_assoc();

$stmt->close();

if (!$applicant) {
    $conn->close();
    die("Applicant not found.");
}

// Display values safely
function displayValue($value) {
    if ($value === null || trim((string)$value) === "") {
        return "Not provided";
    }

    return htmlspecialchars((string)$value);
}

// Check uploaded resume
$resumeName = basename($applicant["resume"] ?? "");
$resumePath = realpath(__DIR__ . "/../uploads/" . $resumeName);
$uploadDirectory = realpath(__DIR__ . "/../uploads");

$resumeAvailable = (
    $resumeName !== "" &&
    $resumePath !== false &&
    $uploadDirectory !== false &&
    dirname($resumePath) === $uploadDirectory &&
    is_file($resumePath)
);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Applicant Details | CareerConnect</title>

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
            background: #16a085;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 6px;
        }

        header a:hover {
            background: #117a65;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 35px auto;
        }

        .profile-header {
            background: linear-gradient(135deg, #102a43, #176b65);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .profile-header h1 {
            margin-top: 0;
        }

        .profile-header p {
            margin-bottom: 0;
        }

        .details-card {
            background: white;
            padding: 28px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        .details-card h2 {
            color: #16a085;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 12px;
            margin-top: 0;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .detail-item {
            padding: 14px;
            background: #f8fafc;
            border-radius: 6px;
            overflow-wrap: anywhere;
        }

        .detail-item strong {
            display: block;
            color: #64748b;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .detail-item span {
            color: #263445;
            font-size: 15px;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin: 25px 0;
        }

        .btn {
            display: inline-block;
            padding: 13px 22px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 15px;
            text-align: center;
        }

        .edit-btn {
            background: #16a085;
            color: white;
        }

        .edit-btn:hover {
            background: #117a65;
        }

        .print-btn {
            background: #102a43;
            color: white;
        }

        .print-btn:hover {
            background: #1b4965;
        }

        .back-btn {
            background: #64748b;
            color: white;
        }

        .back-btn:hover {
            background: #475569;
        }

        .not-available {
            color: #dc3545;
            padding: 10px 0;
        }

        @media (max-width: 650px) {

            .details-grid {
                grid-template-columns: 1fr;
            }

            .container {
                width: 95%;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }

        @media print {

            header,
            .action-buttons {
                display: none;
            }

            body {
                background: white;
            }

            .container {
                width: 100%;
                margin: 0;
            }

            .details-card,
            .profile-header {
                box-shadow: none;
                break-inside: avoid;
            }
        }

    </style>

</head>

<body>

<header>

    <h2>CareerConnect</h2>

    <a href="dashboard.php">← Back to Dashboard</a>

</header>

<div class="container">

    <!-- Applicant Header -->

    <div class="profile-header">

        <h1>
            <?php echo displayValue($applicant["full_name"]); ?>
        </h1>

        <p>
            Registration ID:
            <?php echo displayValue($applicant["registration_id"]); ?>
        </p>

    </div>

    <!-- Personal Information -->

    <div class="details-card">

        <h2>Personal Information</h2>

        <div class="details-grid">

            <div class="detail-item">
                <strong>Full Name</strong>
                <span><?php echo displayValue($applicant["full_name"]); ?></span>
            </div>

            <div class="detail-item">
                <strong>Email Address</strong>
                <span><?php echo displayValue($applicant["email"]); ?></span>
            </div>

            <div class="detail-item">
                <strong>Phone Number</strong>
                <span><?php echo displayValue($applicant["phone"]); ?></span>
            </div>

            <div class="detail-item">
                <strong>Date of Birth</strong>
                <span><?php echo displayValue($applicant["dob"]); ?></span>
            </div>

            <div class="detail-item">
                <strong>Gender</strong>
                <span><?php echo displayValue($applicant["gender"]); ?></span>
            </div>

            <div class="detail-item">
                <strong>City</strong>
                <span><?php echo displayValue($applicant["city"]); ?></span>
            </div>

            <div class="detail-item">
                <strong>State</strong>
                <span><?php echo displayValue($applicant["state"]); ?></span>
            </div>

            <div class="detail-item">
                <strong>Address</strong>
                <span><?php echo displayValue($applicant["address"]); ?></span>
            </div>

        </div>

    </div>

    <!-- Educational Information -->

    <div class="details-card">

        <h2>Educational Information</h2>

        <div class="details-grid">

            <div class="detail-item">
                <strong>Qualification</strong>
                <span><?php echo displayValue($applicant["qualification"]); ?></span>
            </div>

            <div class="detail-item">
                <strong>Specialization</strong>
                <span><?php echo displayValue($applicant["specialization"]); ?></span>
            </div>

            <div class="detail-item">
                <strong>College</strong>
                <span><?php echo displayValue($applicant["college"]); ?></span>
            </div>

            <div class="detail-item">
                <strong>Graduation Year</strong>
                <span><?php echo displayValue($applicant["graduation_year"]); ?></span>
            </div>

        </div>

    </div>

    <!-- Professional Information -->

    <div class="details-card">

        <h2>Professional Information</h2>

        <div class="details-grid">

            <div class="detail-item">
                <strong>Experience</strong>
                <span><?php echo displayValue($applicant["experience"]); ?></span>
            </div>

            <div class="detail-item">
                <strong>Skills</strong>
                <span><?php echo displayValue($applicant["skills"]); ?></span>
            </div>

            <div class="detail-item">
                <strong>Preferred Job</strong>
                <span><?php echo displayValue($applicant["preferred_job"]); ?></span>
            </div>

            <div class="detail-item">
                <strong>Expected Salary</strong>
                <span><?php echo displayValue($applicant["expected_salary"]); ?></span>
            </div>

        </div>

    </div>

    <!-- Resume -->

    <div class="details-card">

        <h2>Resume</h2>

        <?php if ($resumeAvailable): ?>

            <p>Your resume has been uploaded successfully.</p>

            <a
                class="btn edit-btn"
                href="../uploads/<?php echo rawurlencode($resumeName); ?>"
                download
            >
                Download Resume
            </a>

        <?php else: ?>

            <p class="not-available">
                No resume is available for this applicant.
            </p>

        <?php endif; ?>

    </div>

    <!-- Action Buttons -->

    <div class="action-buttons">

        <a
            href="edit_applicant.php?id=<?php echo (int)$applicant["id"]; ?>"
            class="btn edit-btn"
        >
            Edit Applicant
        </a>

        <button
            class="btn print-btn"
            onclick="window.print()"
        >
            Print Applicant Details
        </button>

        <a href="dashboard.php" class="btn back-btn">
            Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>

<?php
$conn->close();
?>

