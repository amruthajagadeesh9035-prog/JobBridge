```php
<?php
session_start();
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $registration_id = strtoupper(trim($_POST["registration_id"] ?? ""));
    $password = $_POST["password"] ?? "";

    if ($registration_id === "" || $password === "") {

        $error = "Please enter your Registration ID and password.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, registration_id, full_name, email, password_hash
             FROM applicants
             WHERE registration_id = ?
             LIMIT 1"
        );

        if (!$stmt) {

            $error = "Unable to process login. Please try again.";

        } else {

            $stmt->bind_param("s", $registration_id);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($user = $result->fetch_assoc()) {

                if (
                    !empty($user["password_hash"]) &&
                    password_verify($password, $user["password_hash"])
                ) {

                    session_regenerate_id(true);

                    $_SESSION["applicant_id"] = $user["id"];
                    $_SESSION["applicant_registration_id"] =
                        $user["registration_id"];
                    $_SESSION["applicant_name"] = $user["full_name"];
                    $_SESSION["applicant_email"] = $user["email"];

                    $stmt->close();

                    header("Location: applicant_dashboard.php");
                    exit;

                } else {

                    $error = "Invalid Registration ID or password.";
                }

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

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Applicant Login | CareerConnect</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

        .login-container {
            max-width: 430px;
            margin: 70px auto;
            padding: 35px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }

        .login-container h2 {
            text-align: center;
            color: #152c50;
            margin-bottom: 10px;
        }

        .login-container .intro {
            text-align: center;
            color: #65748b;
            margin-bottom: 25px;
        }

        .login-container label {
            display: block;
            font-weight: 600;
            margin-bottom: 7px;
            color: #35445c;
        }

        .login-container input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ccd6df;
            border-radius: 7px;
            box-sizing: border-box;
            font: inherit;
        }

        .login-container button {
            width: 100%;
            padding: 14px;
            background: #16a085;
            color: white;
            border: none;
            border-radius: 7px;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .login-container button:hover {
            background: #117a65;
        }

        .error-message {
            background: #fff0f0;
            color: #a32222;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .login-container p {
            text-align: center;
            margin-top: 20px;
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

<div class="login-container">

    <h2>Applicant Login</h2>

    <p class="intro">
        Login to access your CareerConnect account.
    </p>

    <?php if ($error !== ""): ?>

        <div class="error-message">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <label>Registration ID</label>

        <input
            type="text"
            name="registration_id"
            placeholder="Enter your Registration ID"
            required
            value="<?= htmlspecialchars($_POST['registration_id'] ?? '') ?>"
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Enter your password"
            required
            autocomplete="current-password"
        >

        <button type="submit">
            Login
        </button>

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register here</a>
    </p>

</div>

</body>
</html>
```