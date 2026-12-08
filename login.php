
<?php
// IMPORTANT: Keep this as the very first content in the file.
// Save the file as UTF-8 without BOM.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $registration_id = trim($_POST["registration_id"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($registration_id === "" || $password === "") {
        $error = "Please enter your Registration ID and Password.";
    } else {

        $stmt = $conn->prepare(
            "SELECT id, registration_id, full_name, email, password_hash
             FROM applicants
             WHERE registration_id = ?
             LIMIT 1"
        );

        if (!$stmt) {
            error_log("Applicant login prepare failed: " . $conn->error);
            $error = "Unable to process login right now. Please try again.";
        } else {

            $stmt->bind_param("s", $registration_id);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {

                $applicant = $result->fetch_assoc();

                if (
                    !empty($applicant["password_hash"]) &&
                    password_verify($password, $applicant["password_hash"])
                ) {

                    session_regenerate_id(true);

                    $_SESSION["applicant_id"] = $applicant["id"];
                    $_SESSION["applicant_registration_id"] = $applicant["registration_id"];
                    $_SESSION["applicant_name"] = $applicant["full_name"];
                    $_SESSION["applicant_email"] = $applicant["email"];

                    $stmt->close();

                    header("Location: applicant_dashboard.php");
                    exit;

                } else {
                    $error = "Incorrect Registration ID or Password.";
                }

            } else {
                $error = "Incorrect Registration ID or Password.";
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
    <title>Applicant Login | CareerConnect</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #243247;
        }

        nav {
            background: #102b46;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }

        nav .links {
            display: flex;
            gap: 22px;
            flex-wrap: wrap;
        }

        nav .links a {
            color: white;
            text-decoration: none;
            font-size: 15px;
        }

        nav .links a:hover {
            color: #f5bd55;
        }

        .login-container {
            width: 90%;
            max-width: 430px;
            margin: 65px auto;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .login-container h2 {
            text-align: center;
            color: #102b46;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #68778a;
            margin-bottom: 28px;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccd5df;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #1769aa;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 23px;
            background: #1769aa;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #102b46;
        }

        .error {
            padding: 12px;
            margin-bottom: 15px;
            color: #a12626;
            background: #ffeaea;
            border-radius: 6px;
            text-align: center;
        }

        .register-link {
            text-align: center;
            margin-top: 22px;
        }

        .register-link a {
            color: #1769aa;
            font-weight: bold;
            text-decoration: none;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #68778a;
        }
    </style>
</head>

<body>

<nav>
    <a href="index.php" class="logo">CareerConnect</a>

    <div class="links">
        <a href="index.php">Home</a>
        <a href="index.php#about">About</a>
        <a href="index.php#jobs">Jobs</a>
    </div>
</nav>

<div class="login-container">

    <h2>Applicant Login</h2>

    <p class="subtitle">
        Login to access your CareerConnect account.
    </p>

    <?php if ($error !== ""): ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <label for="registration_id">Registration ID</label>
        <input
            type="text"
            id="registration_id"
            name="registration_id"
            placeholder="Enter your Registration ID"
            value="<?php echo htmlspecialchars($_POST["registration_id"] ?? ""); ?>"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            required
        >

        <button type="submit">Login</button>

    </form>

    <div class="register-link">
        Don't have an account?
        <a href="register.php">Register here</a>
    </div>

</div>

<footer>
    &copy; <?php echo date("Y"); ?> CareerConnect. All rights reserved.
</footer>

</body>
</html>
