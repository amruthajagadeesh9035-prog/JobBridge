
<?php
require_once "db.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = $_POST["dob"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $address = trim($_POST["address"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $state = trim($_POST["state"] ?? "");
    $qualification = trim($_POST["qualification"] ?? "");
    $specialization = trim($_POST["specialization"] ?? "");
    $college = trim($_POST["college"] ?? "");
    $graduation_year = $_POST["graduation_year"] ?? null;
    $experience = $_POST["experience"] ?? "";
    $skills = trim($_POST["skills"] ?? "");
    $preferred_job = $_POST["preferred_job"] ?? "";
    $expected_salary = trim($_POST["expected_salary"] ?? "");

    if ($full_name === "" || $email === "" || $phone === "") {
        $errors[] = "Please fill in your name, email and phone number.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($errors)) {
        $registration_id = "CC" . date("Ymd") . strtoupper(bin2hex(random_bytes(3)));
        $resume_name = null;

        if (isset($_FILES["resume"]) && $_FILES["resume"]["error"] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES["resume"]["error"] === UPLOAD_ERR_OK) {
                $allowed = ["pdf", "doc", "docx"];
                $extension = strtolower(pathinfo($_FILES["resume"]["name"], PATHINFO_EXTENSION));

                if (in_array($extension, $allowed, true) &&
                    $_FILES["resume"]["size"] <= 5 * 1024 * 1024) {

                    $uploadDir = __DIR__ . "/uploads/";

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $resume_name = bin2hex(random_bytes(16)) . "." . $extension;
                    $destination = $uploadDir . $resume_name;

                    if (!move_uploaded_file($_FILES["resume"]["tmp_name"], $destination)) {
                        $errors[] = "Resume upload failed.";
                    }
                } else {
                    $errors[] = "Upload a PDF, DOC or DOCX resume up to 5 MB.";
                }
            } else {
                $errors[] = "There was a problem uploading your resume.";
            }
        }

        if (empty($errors)) {
            $sql = "INSERT INTO applicants
            (registration_id, full_name, email, phone, dob, gender, address,
            city, state, qualification, specialization, college,
            graduation_year, experience, skills, preferred_job,
            expected_salary, resume)
            VALUES (?, ?, ?, ?, NULLIF(?, ''), ?, ?, ?, ?, ?, ?, ?, NULLIF(?, ''), ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            if ($stmt) {
                $year = $graduation_year ? (string)$graduation_year : "";

                $stmt->bind_param(
                    "ssssssssssssssssss",
                    $registration_id,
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
                    $year,
                    $experience,
                    $skills,
                    $preferred_job,
                    $expected_salary,
                    $resume_name
                );

                if ($stmt->execute()) {
                    header("Location: success.php?id=" . urlencode($registration_id));
                    exit;
                } else {
                    $errors[] = "Registration failed: " . $stmt->error;
                }

                $stmt->close();
            } else {
                $errors[] = "Unable to prepare the registration query.";
            }
        }

        // Remove an uploaded file if registration failed.
        if (!empty($errors) && $resume_name !== null &&
            is_file(__DIR__ . "/uploads/" . $resume_name)) {
            unlink(__DIR__ . "/uploads/" . $resume_name);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Seeker Registration | CareerConnect</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .registration-wrapper {
            max-width: 950px;
            margin: 45px auto;
            padding: 35px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }
        .registration-wrapper h1 {
            color: #152c50;
            text-align: center;
            margin-bottom: 10px;
        }
        .registration-wrapper .intro {
            text-align: center;
            color: #65748b;
            margin-bottom: 30px;
        }
        .form-section {
            margin-top: 28px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e7efed;
            color: #168b76;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-top: 20px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 7px;
            color: #35445c;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd6df;
            border-radius: 7px;
            font: inherit;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 90px;
        }
        .full-width {
            grid-column: 1 / -1;
        }
        .submit-registration {
            margin-top: 28px;
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 7px;
            background: #16a085;
            color: white;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }
        .submit-registration:hover {
            background: #117a65;
        }
        .error-list {
            background: #fff0f0;
            color: #a32222;
            padding: 15px 30px;
            border-radius: 7px;
        }
        @media(max-width: 650px) {
            .registration-wrapper {
                margin: 20px;
                padding: 22px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .full-width {
                grid-column: auto;
            }
        }
    </style>
</head>
<body>

<header>
    <nav class="navbar">
        <h2>Career<span>Connect</span></h2>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="index.php#about">About</a>
            <a href="index.php#jobs">Jobs</a>
        </div>
    </nav>
</header>

<div class="registration-wrapper">
    <h1>Job Seeker Registration</h1>
    <p class="intro">Complete your details to register with CareerConnect.</p>

    <?php if (!empty($errors)): ?>
        <ul class="error-list">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <h3 class="form-section">Personal Information</h3>

        <div class="form-grid">
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="full_name" required value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Phone Number *</label>
                <input type="tel" name="phone" required value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob" value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender">
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                    <option>Prefer not to say</option>
                </select>
            </div>

            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>State</label>
                <input type="text" name="state" value="<?= htmlspecialchars($_POST['state'] ?? '') ?>">
            </div>

            <div class="form-group full-width">
                <label>Address</label>
                <textarea name="address"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
            </div>
        </div>

        <h3 class="form-section">Educational Information</h3>

        <div class="form-grid">
            <div class="form-group">
                <label>Highest Qualification</label>
                <select name="qualification">
                    <option value="">Select Qualification</option>
                    <option>SSLC</option>
                    <option>PUC / Diploma</option>
                    <option>Undergraduate</option>
                    <option>Postgraduate</option>
                    <option>PhD</option>
                </select>
            </div>

            <div class="form-group">
                <label>Specialization</label>
                <input type="text" name="specialization" value="<?= htmlspecialchars($_POST['specialization'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>College / University</label>
                <input type="text" name="college" value="<?= htmlspecialchars($_POST['college'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Graduation Year</label>
                <input type="number" name="graduation_year" min="1950" max="2100" value="<?= htmlspecialchars($_POST['graduation_year'] ?? '') ?>">
            </div>
        </div>

        <h3 class="form-section">Professional Information</h3>

        <div class="form-grid">
            <div class="form-group">
                <label>Work Experience</label>
                <select name="experience">
                    <option value="">Select Experience</option>
                    <option>Fresher</option>
                    <option>Less than 1 year</option>
                    <option>1-3 years</option>
                    <option>3-5 years</option>
                    <option>More than 5 years</option>
                </select>
            </div>

            <div class="form-group">
                <label>Preferred Job Role</label>
                <select name="preferred_job">
                    <option value="">Select Job Role</option>
                    <option>Software Developer</option>
                    <option>Web Developer</option>
                    <option>Data Analyst</option>
                    <option>UI/UX Designer</option>
                    <option>Digital Marketer</option>
                    <option>HR Executive</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Expected Salary</label>
                <input type="text" name="expected_salary" placeholder="e.g. 4 LPA" value="<?= htmlspecialchars($_POST['expected_salary'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Skills</label>
                <input type="text" name="skills" placeholder="PHP, MySQL, HTML, CSS" value="<?= htmlspecialchars($_POST['skills'] ?? '') ?>">
            </div>

            <div class="form-group full-width">
                <label>Upload Resume (PDF, DOC, DOCX - Max 5 MB)</label>
                <input type="file" name="resume" accept=".pdf,.doc,.docx">
            </div>
        </div>

        <button type="submit" class="submit-registration">
            Submit Registration
        </button>
    </form>
</div>

<footer>
    <p>© 2026 CareerConnect. All Rights Reserved.</p>
</footer>

</body>
</html>
