
<?php
require_once "db.php";

$search = trim($_GET["search"] ?? "");

if ($search !== "") {
    $stmt = $conn->prepare(
        "SELECT * FROM jobs
         WHERE job_title LIKE ?
         OR company_name LIKE ?
         OR location LIKE ?
         OR job_type LIKE ?
         ORDER BY id DESC"
    );

    $term = "%" . $search . "%";
    $stmt->bind_param("ssss", $term, $term, $term, $term);
    $stmt->execute();
    $jobs = $stmt->get_result();
} else {
    $jobs = $conn->query("SELECT * FROM jobs ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Available Jobs | CareerConnect</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #f3f6f8;
    color: #263238;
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

header h2 span {
    color: #16a085;
}

nav {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

nav a {
    color: white;
    text-decoration: none;
    font-size: 14px;
}

nav a:hover {
    color: #16a085;
}

.hero {
    background: linear-gradient(135deg, #102a43, #176b65);
    color: white;
    padding: 65px 20px;
    text-align: center;
}

.hero h1 {
    font-size: 36px;
    margin-bottom: 12px;
}

.hero p {
    color: #e0eeee;
}

.search-section {
    max-width: 850px;
    margin: -28px auto 35px;
    padding: 0 15px;
    position: relative;
}

.search-form {
    display: flex;
    gap: 10px;
    background: white;
    padding: 12px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.12);
}

.search-form input {
    flex: 1;
    min-width: 0;
    border: none;
    outline: none;
    padding: 12px;
    font-size: 14px;
}

.search-form button {
    background: #16a085;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 7px;
    cursor: pointer;
    font-weight: 600;
}

.container {
    width: 90%;
    max-width: 1150px;
    margin: 0 auto 50px;
}

.section-title {
    margin-bottom: 25px;
    color: #102a43;
}

.job-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 22px;
}

.job-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
    border: 1px solid #edf0f2;
}

.job-card h3 {
    color: #102a43;
    font-size: 19px;
    margin-bottom: 8px;
}

.company {
    color: #16a085;
    font-weight: 600;
    margin-bottom: 15px;
}

.job-info {
    color: #666;
    font-size: 13px;
    margin: 9px 0;
}

.description {
    color: #666;
    font-size: 13px;
    line-height: 1.7;
    margin: 15px 0;
}

.view-btn {
    display: inline-block;
    margin-top: 12px;
    padding: 11px 20px;
    background: #16a085;
    color: white;
    border-radius: 7px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

.view-btn:hover {
    background: #117864;
}

.empty {
    background: white;
    padding: 40px;
    text-align: center;
    border-radius: 10px;
    color: #777;
    grid-column: 1 / -1;
}

footer {
    background: #102a43;
    color: white;
    text-align: center;
    padding: 22px;
}

@media(max-width: 600px) {
    header {
        padding: 18px 4%;
    }

    .hero h1 {
        font-size: 27px;
    }

    .search-form {
        flex-direction: column;
    }

    .search-form button {
        width: 100%;
    }
}
</style>
</head>

<body>

<header>
    <h2>Career<span>Connect</span></h2>

    <nav>
        <a href="index.php">Home</a>
        <a href="jobs.php">Jobs</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<section class="hero">
    <h1>Explore Career Opportunities</h1>
    <p>Find the right job and take the next step in your career.</p>
</section>

<section class="search-section">
    <form method="GET" action="jobs.php" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search job title, company or location..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <button type="submit">Search Jobs</button>

    </form>
</section>

<div class="container">

    <h2 class="section-title">
        <?php echo $search !== "" ? "Search Results" : "Latest Job Vacancies"; ?>
    </h2>

    <div class="job-grid">

        <?php if ($jobs && $jobs->num_rows > 0): ?>

            <?php while ($job = $jobs->fetch_assoc()): ?>

                <div class="job-card">

                    <h3>
                        <?php echo htmlspecialchars($job["job_title"]); ?>
                    </h3>

                    <p class="company">
                        <?php echo htmlspecialchars($job["company_name"]); ?>
                    </p>

                    <p class="job-info">
                        <strong>Location:</strong>
                        <?php echo htmlspecialchars($job["location"]); ?>
                    </p>

                    <p class="job-info">
                        <strong>Job Type:</strong>
                        <?php echo htmlspecialchars($job["job_type"]); ?>
                    </p>

                    <p class="job-info">
                        <strong>Salary:</strong>
                        <?php echo htmlspecialchars($job["salary"] ?: "Not specified"); ?>
                    </p>

                    <p class="job-info">
                        <strong>Experience:</strong>
                        <?php echo htmlspecialchars($job["experience"] ?: "Not specified"); ?>
                    </p>

                    <p class="description">
                        <?php
                        $description = $job["job_description"] ?? "";
                        echo htmlspecialchars(
                            strlen($description) > 120
                                ? substr($description, 0, 120) . "..."
                                : $description
                        );
                        ?>
                    </p>

                    <a
                        href="job_details.php?id=<?php echo (int)$job["id"]; ?>"
                        class="view-btn"
                    >
                        View Details
                    </a>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty">
                <h3>No Jobs Found</h3>
                <p>Try another search or check back later for new vacancies.</p>
            </div>

        <?php endif; ?>

    </div>

</div>

<footer>
    <p>© 2026 CareerConnect. All Rights Reserved.</p>
</footer>

</body>
</html>
