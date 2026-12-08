
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/db.php";

$error = "";

// Redirect if applicant is already logged in
if (isset($_SESSION["applicant_id"])) {
    header("Location: applicant_dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $registration_id = strtoupper(trim($_POST["registration_id"] ?? ""));
    $password = $_POST["password"] ?? "";

    if ($registration_id === "" || $password === "") {

        $error = "Please enter your Registration ID and password.";

    } else {

        $sql = "SELECT id, registration_id, full_name, email, password_hash
                FROM applicants
                WHERE registration_id = ?
                LIMIT 1";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            error_log("Login prepare failed: " . $conn->error);
            $error = "Something went wrong. Please try again.";

        } else {

            $stmt->bind_param("s", $registration_id);
            $stmt->execute();

            $result = $stmt->get_result();
            $applicant = $result->fetch_assoc();

            if (
                $applicant &&
                !empty($applicant["password_hash"]) &&
                password_verify($password, $applicant["password_hash"])
            ) {

                // Regenerate session ID after successful login
                session_regenerate_id(true);

                $_SESSION["applicant_id"] = $applicant["id"];
                $_SESSION["applicant_registration_id"] = $applicant["registration_id"];
                $_SESSION["applicant_name"] = $applicant["full_name"];
                $_SESSION["applicant_email"] = $applicant["email"];

                $stmt->close();

                header("Location: applicant_dashboard.php");
                exit;

            } else {

                $error = "Invalid Registration ID or password.";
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
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            display: flex;
            flex-direction: column;
        }

        nav {
            width: 100%;
            padding: 18px 7%;
            background: #172554;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 22px;
            font-size: 15px;
        }

        nav a:hover {
            color: #fbbf24;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
            margin: 65px auto;
            padding: 35px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.10);
        }

        .login-container h1 {
            text-align: center;
            color: #172554;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 28px;
            font-size: 14px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 20px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            outline: none;
            font-size: 15px;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37,99,235,0.12);
        }

        button {
            width: 100%;
            padding: 14px;
            background: #1d4ed8;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1e40af;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 18px;
            text-align: center;
            font-size: 14px;
        }

        .register-link {
            text-align: center;
            margin-top: 22px;
            color: #64748b;
            font-size: 14px;
        }

        .register-link a {
            color: #1d4ed8;
            font-weight: bold;
            text-decoration: none;
        }

        footer {
            margin-top: auto;
            padding: 18px;
            text-align: center;
            background: #172554;
            color: white;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            nav {
                flex-direction: column;
                gap: 14px;
            }

            nav a {
                margin: 0 7px;
            }

            .login-container {
                margin: 35px 18px;
                width: auto;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="index.php" class="logo">CareerConnect</a>

    <div>
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="login.php">Applicant Login</a>
    </div>
</nav>

<div class="login-container">

    <h1>Applicant Login</h1>

    <p class="subtitle">
        Login to access your CareerConnect account.
    </p>

    <?php if ($error !== ""): ?>
        <div class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <label for="registration_id">Registration ID</label>

        <input
            type="text"
            id="registration_id"
            name="registration_id"
            placeholder="Enter your Registration ID"
            value="<?= htmlspecialchars($_POST["registration_id"] ?? "", ENT_QUOTES, "UTF-8") ?>"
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
    &copy; <?= date("Y") ?> CareerConnect. All Rights Reserved.
</footer>

</body>
</html>
