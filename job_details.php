
<?php
require_once "db.php";

// Get job ID
$job_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$job_id) {
    die("Invalid job selected.");
}

// Fetch job details
$stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
$stmt->bind_param("i", $job_id);
$stmt->execute();

$result = $stmt->get_result();
$job = $result->fetch_assoc();

$stmt->close();

if (!$job) {
    die("Job vacancy not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($job["job_title"]); ?> | CareerConnect
    </title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f7f8;
            color: #333;
        }

        .details-container {
            max-width: 900px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .details-container h1 {
            color: #123b46;
            margin-bottom: 10px;
        }

        .company {
            color: #16a085;
            font-size: 19px;
            font-weight: bold;
        }

        .job-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin: 30px 0;
        }

        .info-box {
            background: #eaf5f3;
            padding: 16px;
            border-radius: 8px;
        }

        .info-box strong {
            display: block;
            color: #123b46;
            margin-bottom: 7px;
        }

        .section {
            margin-top: 25px;
        }

        .section h3 {
            color: #123b46;
            border-bottom: 2px solid #16a085;
            padding-bottom: 8px;
        }

        .description {
            line-height: 1.8;
            white-space: pre-line;
        }

        .buttons {
            display: flex;
            gap: 15px;
            margin-top: 35px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 13px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
        }

        .apply-btn {
            background: #16a085;
            color: white;
        }

        .apply-btn:hover {
            background: #117a65;
        }

        .back-btn {
            background: #123b46;
            color: white;
        }

        .back-btn:hover {
            background: #0b2830;
        }

        @media(max-width: 600px) {
            .details-container {
                margin: 20px;
                padding: 20px;
            }

            .job-info {
                grid-template-columns: 1fr;
            }

            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="details-container">

    <h1>
        <?php echo htmlspecialchars($job["job_title"]); ?>
    </h1>

    <p class="company">
        <?php echo htmlspecialchars($job["company_name"]); ?>
    </p>

    <div class="job-info">

        <div class="info-box">
            <strong>Location</strong>
            <?php echo htmlspecialchars($job["location"]); ?>
        </div>

        <div class="info-box">
            <strong>Job Type</strong>
            <?php echo htmlspecialchars($job["job_type"]); ?>
        </div>

        <div class="info-box">
            <strong>Salary</strong>
            <?php echo htmlspecialchars($job["salary"] ?: "Not specified"); ?>
        </div>

        <div class="info-box">
            <strong>Qualification</strong>
            <?php echo htmlspecialchars($job["qualification"] ?: "Not specified"); ?>
        </div>

        <div class="info-box">
            <strong>Experience</strong>
            <?php echo htmlspecialchars($job["experience"] ?: "Not specified"); ?>
        </div>

        <div class="info-box">
            <strong>Posted Date</strong>
            <?php echo date("d M Y", strtotime($job["created_at"])); ?>
        </div>

    </div>

    <div class="section">
        <h3>Job Description</h3>

        <p class="description">
            <?php echo nl2br(htmlspecialchars($job["job_description"] ?: "No description available.")); ?>
        </p>
    </div>

    <div class="section">
        <h3>Skills Required</h3>

        <p class="description">
            <?php echo nl2br(htmlspecialchars($job["skills_required"] ?: "Not specified")); ?>
        </p>
    </div>

    <div class="buttons">

        <a href="apply_job.php?id=<?php echo (int)$job["id"]; ?>"
           class="btn apply-btn">
            Apply Now
        </a>

        <a href="jobs.php" class="btn back-btn">
            Back to Jobs
        </a>

    </div>

</div>

</body>
</html>
