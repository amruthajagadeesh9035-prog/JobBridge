
<?php
session_start();
require_once "../db.php";

// Check admin login
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

// Fetch all job applications
$sql = "SELECT
            ja.id AS application_id,
            ja.application_status,
            ja.applied_at,
            a.registration_id,
            a.full_name,
            a.email,
            a.phone,
            j.job_title,
            j.company_name,
            j.location
        FROM job_applications ja
        INNER JOIN applicants a ON ja.applicant_id = a.id
        INNER JOIN jobs j ON ja.job_id = j.id
        ORDER BY ja.applied_at DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Unable to fetch applications: " . htmlspecialchars($conn->error));
}

$total_applications = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Applications | CareerConnect</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f7f8;
            color: #333;
        }

        .header {
            background: #123b46;
            color: white;
            padding: 22px 30px;
        }

        .header h2 {
            margin: 0;
        }

        .container {
            max-width: 1250px;
            margin: 35px auto;
            padding: 25px;
        }

        .summary {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .summary h3 {
            color: #123b46;
            margin: 0 0 8px;
        }

        .summary p {
            margin: 0;
            font-size: 17px;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        th {
            background: #123b46;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            vertical-align: middle;
        }

        tr:hover {
            background: #f0f8f7;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #fff3cd;
            color: #856404;
            font-weight: bold;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #777;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 22px;
            background: #16a085;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .back-btn:hover {
            background: #117a65;
        }

        @media(max-width: 600px) {
            .container {
                padding: 12px;
            }

            .table-container {
                padding: 10px;
            }
        }
    </style>
</head>

<body>

<div class="header">
    <h2>CareerConnect - Job Applications</h2>
</div>

<div class="container">

    <div class="summary">
        <h3>Total Applications</h3>
        <p>
            <?php echo $total_applications; ?> application(s) received
        </p>
    </div>

    <div class="table-container">

        <h2>Applicant Details</h2>

        <?php if ($total_applications > 0): ?>

            <table>
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Registration ID</th>
                        <th>Applicant Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Location</th>
                        <th>Applied Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                $count = 1;

                while ($row = $result->fetch_assoc()):
                ?>

                    <tr>
                        <td><?php echo $count++; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row["registration_id"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["full_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["email"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["phone"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["job_title"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["company_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["location"]); ?>
                        </td>

                        <td>
                            <?php echo date("d M Y", strtotime($row["applied_at"])); ?>
                        </td>

                        <td>
                            <span class="status">
                                <?php echo htmlspecialchars($row["application_status"]); ?>
                            </span>
                        </td>
                    </tr>

                <?php endwhile; ?>

                </tbody>
            </table>

        <?php else: ?>

            <div class="empty">
                <h3>No Applications Found</h3>
                <p>Job applications will appear here when applicants apply.</p>
            </div>

        <?php endif; ?>

    </div>

    <a href="dashboard.php" class="back-btn">
        Back to Dashboard
    </a>

</div>

</body>
</html>

<?php
$result->free();
$conn->close();
?>
