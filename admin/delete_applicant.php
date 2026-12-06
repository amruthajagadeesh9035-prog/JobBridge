
<?php
session_start();
require_once "../db.php";

// Check admin login
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit;
}

// Get applicant ID
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: dashboard.php");
    exit;
}

// Delete applicant
$stmt = $conn->prepare("DELETE FROM applicants WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();

    header("Location: dashboard.php?message=deleted");
    exit;
}

$stmt->close();
$conn->close();

die("Unable to delete applicant. Please try again.");
?>
