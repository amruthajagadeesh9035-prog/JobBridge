
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | CareerConnect</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f1f6f8;
    color: #243447;
}

.navbar {
    background: #10283f;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.navbar h2 {
    color: white;
    font-size: 25px;
}

.navbar h2 span {
    color: #31c6ad;
}

.nav-links {
    display: flex;
    gap: 24px;
    flex-wrap: wrap;
}

.nav-links a {
    color: white;
    text-decoration: none;
    font-weight: 500;
}

.nav-links a:hover {
    color: #31c6ad;
}

.hero {
    background: linear-gradient(120deg, #10283f, #176d70);
    color: white;
    padding: 45px 20px 75px;
    text-align: center;
}

.hero h1 {
    font-size: 34px;
    margin-bottom: 12px;
}

.hero p {
    color: #d7e9e9;
}

.registration-wrapper {
    width: 92%;
    max-width: 950px;
    margin: -35px auto 45px;
    background: white;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 12px 40px rgba(16,40,63,.12);
}

.intro {
    text-align: center;
    color: #758394;
    margin-bottom: 30px;
    line-height: 1.6;
}

.form-section {
    color: #176d70;
    font-size: 19px;
    margin: 30px 0 18px;
    padding-bottom: 12px;
    border-bottom: 2px solid #e4f1ef;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 8px;
    color: #34485a;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #d6e0e7;
    border-radius: 9px;
    background: #fbfdfe;
    color: #243447;
    font: inherit;
    outline: none;
    transition: .2s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #159b8c;
    box-shadow: 0 0 0 3px rgba(21,155,140,.12);
    background: white;
}

.form-group textarea {
    min-height: 95px;
    resize: vertical;
}

.full-width {
    grid-column: 1 / -1;
}

.submit-registration {
    width: 100%;
    padding: 16px;
    margin-top: 30px;
    background: linear-gradient(100deg, #117c78, #21b69d);
    border: none;
    border-radius: 10px;
    color: white;
    font-size: 17px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.submit-registration:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(17,124,120,.25);
}

.error-list {
    background: #fff0f0;
    color: #a32222;
    padding: 17px 35px;
    border-radius: 9px;
    margin-bottom: 22px;
    line-height: 1.8;
}

.login-link {
    text-align: center;
    margin-top: 24px;
    color: #65748b;
}

.login-link a {
    color: #117c78;
    font-weight: 700;
    text-decoration: none;
}

footer {
    text-align: center;
    background: #10283f;
    color: #d7e9e9;
    padding: 22px;
}

@media(max-width: 650px) {
    .navbar {
        justify-content: center;
        text-align: center;
    }

    .nav-links {
        justify-content: center;
        gap: 16px;
    }

    .hero {
        padding: 35px 15px 65px;
    }

    .hero h1 {
        font-size: 27px;
    }

    .registration-wrapper {
        width: 94%;
        padding: 22px 17px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 16px;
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
            <a href="jobs.php">Jobs</a>
            <a href="login.php">Login</a>
        </div>
    </nav>
</header>

<section class="hero">
    <h1>Create Your CareerConnect Account</h1>
    <p>Take the next step towards your career opportunities.</p>
</section>

<div class="registration-wrapper">

    <h2 style="text-align:center;color:#10283f;">
        Job Seeker Registration
    </h2>

    <p class="intro">
        Complete your details to join CareerConnect.
        Fields marked * are required.
    </p>

    <?php if (!empty($errors)): ?>
        <ul class="error-list">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <h3 class="form-section">01 · Personal Information</h3>

        <div class="form-grid">
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="full_name" required
                value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" required
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Phone Number *</label>
                <input type="tel" name="phone" required
                value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob"
                value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender">
                    <option value="">Select Gender</option>
                    <?php foreach (["Male","Female","Other","Prefer not to say"] as $g): ?>
                    <option value="<?= htmlspecialchars($g) ?>"
                    <?= (($_POST['gender'] ?? '') === $g) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($g) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>City</label>
                <input type="text" name="city"
                value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>State</label>
                <input type="text" name="state"
                value="<?= htmlspecialchars($_POST['state'] ?? '') ?>">
            </div>

            <div class="form-group full-width">
                <label>Address</label>
                <textarea name="address"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
            </div>
        </div>

        <h3 class="form-section">02 · Educational Information</h3>

        <div class="form-grid">
            <div class="form-group">
                <label>Highest Qualification</label>
                <select name="qualification">
                    <option value="">Select Qualification</option>
                    <?php foreach (["SSLC","PUC / Diploma","Undergraduate","Postgraduate","PhD"] as $q): ?>
                    <option value="<?= htmlspecialchars($q) ?>"
                    <?= (($_POST['qualification'] ?? '') === $q) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($q) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Specialization</label>
                <input type="text" name="specialization"
                value="<?= htmlspecialchars($_POST['specialization'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>College / University</label>
                <input type="text" name="college"
                value="<?= htmlspecialchars($_POST['college'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Graduation Year</label>
                <input type="number" name="graduation_year"
                min="1950" max="2100"
                value="<?= htmlspecialchars($_POST['graduation_year'] ?? '') ?>">
            </div>
        </div>

        <h3 class="form-section">03 · Professional Information</h3>

        <div class="form-grid">
            <div class="form-group">
                <label>Work Experience</label>
                <select name="experience">
                    <option value="">Select Experience</option>
                    <?php foreach (["Fresher","Less than 1 year","1-3 years","3-5 years","More than 5 years"] as $e): ?>
                    <option value="<?= htmlspecialchars($e) ?>"
                    <?= (($_POST['experience'] ?? '') === $e) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($e) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Preferred Job Role</label>
                <select name="preferred_job">
                    <option value="">Select Job Role</option>
                    <?php foreach (["Software Developer","Web Developer","Data Analyst","UI/UX Designer","Digital Marketer","HR Executive","Other"] as $j): ?>
                    <option value="<?= htmlspecialchars($j) ?>"
                    <?= (($_POST['preferred_job'] ?? '') === $j) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($j) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Expected Salary</label>
                <input type="text" name="expected_salary"
                placeholder="e.g. 4 LPA"
                value="<?= htmlspecialchars($_POST['expected_salary'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Skills</label>
                <input type="text" name="skills"
                placeholder="PHP, MySQL, HTML, CSS"
                value="<?= htmlspecialchars($_POST['skills'] ?? '') ?>">
            </div>

            <div class="form-group full-width">
                <label>Upload Resume (PDF, DOC, DOCX – Max 5 MB)</label>
                <input type="file" name="resume" accept=".pdf,.doc,.docx">
            </div>
        </div>

        <h3 class="form-section">04 · Create Login Password</h3>

        <div class="form-grid">
            <div class="form-group">
                <label>Create Password *</label>
                <input type="password" name="password"
                minlength="8" required autocomplete="new-password"
                placeholder="Minimum 8 characters">
            </div>

            <div class="form-group">
                <label>Confirm Password *</label>
                <input type="password" name="confirm_password"
                minlength="8" required autocomplete="new-password"
                placeholder="Enter password again">
            </div>
        </div>

        <button type="submit" class="submit-registration">
            Submit Registration →
        </button>

    </form>

    <p class="login-link">
        Already registered? <a href="login.php">Login here</a>
    </p>
</div>

<footer>
    <p>© 2026 CareerConnect. All Rights Reserved.</p>
</footer>

</body>
</html>
