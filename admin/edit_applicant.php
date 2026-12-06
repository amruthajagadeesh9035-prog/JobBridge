
<?php
session_start();
require_once "../db.php";

// Check admin login
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
}

if (!$id) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$success = "";

// Update applicant details
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $state = trim($_POST["state"] ?? "");
    $qualification = trim($_POST["qualification"] ?? "");
    $specialization = trim($_POST["specialization"] ?? "");
    $college = trim($_POST["college"] ?? "");
    $graduation_year = trim($_POST["graduation_year"] ?? "");
    $experience = trim($_POST["experience"] ?? "");
    $skills = trim($_POST["skills"] ?? "");
    $preferred_job = trim($_POST["preferred_job"] ?? "");
    $expected_salary = trim($_POST["expected_salary"] ?? "");

    if ($full_name === "" || $email === "" || $phone === "") {
        $error = "Name, email and phone are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        $sql = "UPDATE applicants SET
                full_name = ?,
                email = ?,
                phone = ?,
                dob = NULLIF(?, ''),
                gender = ?,
                address = ?,
                city = ?,
                state = ?,
                qualification = ?,
                specialization = ?,
                college = ?,
                graduation_year = NULLIF(?, ''),
                experience = ?,
                skills = ?,
                preferred_job = ?,
                expected_salary = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssssssssssssssssi",
            $full_name,
            $email,
            $phone,
            $dob,
            $gender,
            $address,
            $city,
            $state,
            $qualification,
            $specialization,
            $college,
            $graduation_year,
            $experience,
            $skills,
            $preferred_job,
            $expected_salary,
            $id
        );

        if ($stmt->execute()) {
            $success = "Applicant details updated successfully!";
        } else {
            $error = "Unable to update applicant details.";
        }

        $stmt->close();
    }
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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Applicant | CareerConnect</title>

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
            background: #16a085;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 6px;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 35px auto;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        .form-card h1 {
            color: #102a43;
            margin-top: 0;
        }

        .section-title {
            color: #16a085;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
            margin-top: 30px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            margin-bottom: 8px;
            font-weight: bold;
            color: #475569;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #16a085;
        }

        .btn {
            padding: 13px 22px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 15px;
        }

        .save-btn {
            background: #16a085;
            color: white;
        }

        .back-btn {
            background: #64748b;
            color: white;
        }

        .actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        @media (max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>CareerConnect</h2>
    <a href="dashboard.php">Back to Dashboard</a>
</header>

<div class="container">

    <div class="form-card">

        <h1>Edit Applicant Details</h1>

        <p>Update the applicant's registration information.</p>

        <?php if ($success !== ""): ?>
            <div class="success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="edit_applicant.php">

            <input type="hidden" name="id" value="<?php echo (int)$applicant["id"]; ?>">

            <h2 class="section-title">Personal Information</h2>

            <div class="form-grid">

                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" required
                        value="<?php echo htmlspecialchars($applicant["full_name"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" required
                        value="<?php echo htmlspecialchars($applicant["email"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="text" name="phone" required
                        value="<?php echo htmlspecialchars($applicant["phone"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="dob"
                        value="<?php echo htmlspecialchars($applicant["dob"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="">Select Gender</option>
                        <?php foreach (["Male", "Female", "Other"] as $option): ?>
                            <option value="<?php echo $option; ?>"
                                <?php echo (($applicant["gender"] ?? "") === $option) ? "selected" : ""; ?>>
                                <?php echo $option; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city"
                        value="<?php echo htmlspecialchars($applicant["city"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>State</label>
                    <input type="text" name="state"
                        value="<?php echo htmlspecialchars($applicant["state"] ?? ""); ?>">
                </div>

                <div class="form-group full">
                    <label>Address</label>
                    <textarea name="address"><?php echo htmlspecialchars($applicant["address"] ?? ""); ?></textarea>
                </div>

            </div>

            <h2 class="section-title">Educational Information</h2>

            <div class="form-grid">

                <div class="form-group">
                    <label>Qualification</label>
                    <input type="text" name="qualification"
                        value="<?php echo htmlspecialchars($applicant["qualification"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>Specialization</label>
                    <input type="text" name="specialization"
                        value="<?php echo htmlspecialchars($applicant["specialization"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>College</label>
                    <input type="text" name="college"
                        value="<?php echo htmlspecialchars($applicant["college"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>Graduation Year</label>
                    <input type="number" name="graduation_year"
                        min="1950" max="2100"
                        value="<?php echo htmlspecialchars($applicant["graduation_year"] ?? ""); ?>">
                </div>

            </div>

            <h2 class="section-title">Professional Information</h2>

            <div class="form-grid">

                <div class="form-group">
                    <label>Experience</label>
                    <input type="text" name="experience"
                        value="<?php echo htmlspecialchars($applicant["experience"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>Preferred Job</label>
                    <input type="text" name="preferred_job"
                        value="<?php echo htmlspecialchars($applicant["preferred_job"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>Expected Salary</label>
                    <input type="text" name="expected_salary"
                        value="<?php echo htmlspecialchars($applicant["expected_salary"] ?? ""); ?>">
                </div>

                <div class="form-group full">
                    <label>Skills</label>
                    <textarea name="skills"><?php echo htmlspecialchars($applicant["skills"] ?? ""); ?></textarea>
                </div>

            </div>

            <div class="actions">

                <button type="submit" class="btn save-btn">
                    Update Applicant
                </button>

                <a href="applicant_details.php?id=<?php echo (int)$applicant["id"]; ?>"
                   class="btn back-btn">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>

<?php
$conn->close();
?>
