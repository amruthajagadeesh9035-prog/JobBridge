
<?php
require_once "db.php";

$registration_id = trim($_GET["id"] ?? "");

if ($registration_id === "") {
    die("Invalid registration ID.");
}

$stmt = $conn->prepare(
    "SELECT * FROM applicants WHERE registration_id = ?"
);

$stmt->bind_param("s", $registration_id);
$stmt->execute();

$result = $stmt->get_result();
$applicant = $result->fetch_assoc();

$stmt->close();

if (!$applicant) {
    die("Registration record not found.");
}

function showValue($value) {
    return htmlspecialchars((string)($value ?? "Not provided"));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful | CareerConnect</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .success-container {
            max-width: 850px;
            margin: 45px auto;
            padding: 35px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }

        .success-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .success-icon {
            font-size: 55px;
            color: #16a085;
        }

        .success-heading h1 {
            color: #168b76;
            margin: 12px 0;
        }

        .registration-number {
            background: #eaf7f3;
            padding: 18px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 30px;
        }

        .registration-number strong {
            color: #117a65;
            font-size: 21px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .detail {
            padding: 14px;
            background: #f5f8fa;
            border-radius: 8px;
        }

        .detail small {
            color: #65748b;
            display: block;
            margin-bottom: 5px;
        }

        .detail strong {
            color: #152c50;
            overflow-wrap: anywhere;
        }

        .success-actions {
            text-align: center;
            margin-top: 30px;
        }

        .success-actions a {
            margin: 5px;
        }

        @media(max-width: 600px) {
            .success-container {
                margin: 20px;
                padding: 22px;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="success-container">

    <div class="success-heading">
        <div class="success-icon">✓</div>
        <h1>Registration Successful!</h1>
        <p>Your details have been submitted successfully.</p>
    </div>

    <div class="registration-number">
        <p>Your Registration ID</p>
        <strong><?= showValue($applicant["registration_id"]) ?></strong>
        <p>Please save this ID for future reference.</p>
    </div>

    <h2>Applicant Biodata</h2>

    <div class="details-grid">

        <div class="detail">
            <small>Full Name</small>
            <strong><?= showValue($applicant["full_name"]) ?></strong>
        </div>

        <div class="detail">
            <small>Email</small>
            <strong><?= showValue($applicant["email"]) ?></strong>
        </div>

        <div class="detail">
            <small>Phone</small>
            <strong><?= showValue($applicant["phone"]) ?></strong>
        </div>

        <div class="detail">
            <small>Date of Birth</small>
            <strong><?= showValue($applicant["dob"]) ?></strong>
        </div>

        <div class="detail">
            <small>Gender</small>
            <strong><?= showValue($applicant["gender"]) ?></strong>
        </div>

        <div class="detail">
            <small>City</small>
            <strong><?= showValue($applicant["city"]) ?></strong>
        </div>

        <div class="detail">
            <small>State</small>
            <strong><?= showValue($applicant["state"]) ?></strong>
        </div>

        <div class="detail">
            <small>Qualification</small>
            <strong><?= showValue($applicant["qualification"]) ?></strong>
        </div>

        <div class="detail">
            <small>Specialization</small>
            <strong><?= showValue($applicant["specialization"]) ?></strong>
        </div>

        <div class="detail">
            <small>College</small>
            <strong><?= showValue($applicant["college"]) ?></strong>
        </div>

        <div class="detail">
            <small>Graduation Year</small>
            <strong><?= showValue($applicant["graduation_year"]) ?></strong>
        </div>

        <div class="detail">
            <small>Experience</small>
            <strong><?= showValue($applicant["experience"]) ?></strong>
        </div>

        <div class="detail">
            <small>Skills</small>
            <strong><?= showValue($applicant["skills"]) ?></strong>
        </div>

        <div class="detail">
            <small>Preferred Job</small>
            <strong><?= showValue($applicant["preferred_job"]) ?></strong>
        </div>

        <div class="detail">
            <small>Expected Salary</small>
            <strong><?= showValue($applicant["expected_salary"]) ?></strong>
        </div>

        <div class="detail">
            <small>Address</small>
            <strong><?= showValue($applicant["address"]) ?></strong>
        </div>

    </div>

    <div class="success-actions">
        <a href="index.php" class="primary-button">Back to Home</a>
    </div>

</div>

<footer>
    <p>© 2026 CareerConnect. All Rights Reserved.</p>
</footer>

</body>
</html>
