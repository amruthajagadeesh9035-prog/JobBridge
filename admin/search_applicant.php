
<?php
session_start();
require_once "../db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

$search = "";
$results = null;

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);

    if ($search !== "") {
        $keyword = "%" . $search . "%";

        $stmt = $conn->prepare(
            "SELECT id, registration_id, full_name, email, phone,
                    qualification, preferred_job
             FROM applicants
             WHERE full_name LIKE ?
                OR email LIKE ?
                OR registration_id LIKE ?
                OR phone LIKE ?
             ORDER BY id DESC"
        );

        $stmt->bind_param(
            "ssss",
            $keyword,
            $keyword,
            $keyword,
            $keyword
        );

        $stmt->execute();
        $results = $stmt->get_result();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Search Applicants | CareerConnect</title>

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
            gap: 15px;
        }

        header h2 {
            margin: 0;
        }

        header a {
            color: white;
            text-decoration: none;
            background: #16a085;
            padding: 10px 16px;
            border-radius: 6px;
        }

        header a:hover {
            background: #117a65;
        }

        .container {
            width: 92%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .search-box,
        .results {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        .search-box h1 {
            margin-top: 0;
            color: #102a43;
        }

        .search-box p {
            color: #64748b;
        }

        form {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        input {
            flex: 1;
            min-width: 220px;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #16a085;
        }

        button {
            background: #16a085;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #117a65;
        }

        .results h2 {
            color: #102a43;
            margin-top: 0;
            margin-bottom: 25px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 950px;
            border-collapse: separate;
            border-spacing: 0;
        }

        th,
        td {
            padding: 18px 20px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        th {
            background: #102a43;
            color: white;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        /* Separate space for the action button */
        th:last-child,
        td:last-child {
            min-width: 155px;
            text-align: center;
        }

        .view-btn {
            display: inline-block;
            background: #16a085;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 6px;
            white-space: nowrap;
            min-width: 120px;
            text-align: center;
            margin: 5px;
        }

        .view-btn:hover {
            background: #117a65;
        }

        .message {
            color: #64748b;
            margin-top: 18px;
        }

        .no-results {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media (max-width: 600px) {
            .container {
                width: 95%;
                margin: 20px auto;
            }

            .search-box,
            .results {
                padding: 20px;
            }

            form {
                flex-direction: column;
            }

            input,
            button {
                width: 100%;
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

    <!-- Search Section -->

    <div class="search-box">

        <h1>Search Applicants</h1>

        <p>
            Search applicants using their name, email,
            registration ID or phone number.
        </p>

        <form method="GET" action="search_applicant.php">

            <input
                type="text"
                name="search"
                placeholder="Enter applicant details..."
                value="<?php echo htmlspecialchars($search); ?>"
                required
            >

            <button type="submit">Search Applicants</button>

        </form>

    </div>

    <!-- Search Results -->

    <?php if ($results !== null): ?>

        <div class="results">

            <h2>Search Results</h2>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Registration ID</th>
                            <th>Applicant Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Qualification</th>
                            <th>Preferred Job</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($results->num_rows > 0): ?>

                            <?php while ($row = $results->fetch_assoc()): ?>

                                <tr>

                                    <td>
                                        <?php echo htmlspecialchars($row["registration_id"] ?? ""); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row["full_name"] ?? ""); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row["email"] ?? ""); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row["phone"] ?? ""); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row["qualification"] ?? ""); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row["preferred_job"] ?? ""); ?>
                                    </td>

                                    <td>
                                        <a
                                            class="view-btn"
                                            href="applicant_details.php?id=<?php echo (int)$row["id"]; ?>"
                                        >
                                            View Details
                                        </a>
                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="no-results">
                                    No matching applicants found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    <?php endif; ?>

</div>

</body>
</html>

<?php
if (isset($stmt)) {
    $stmt->close();
}

$conn->close();
?>
