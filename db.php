
<?php
$localConfigFile = __DIR__ . "/db.local.php";
$localConfig = [];

if (file_exists($localConfigFile)) {
    $localConfig = require $localConfigFile;
}

$host = getenv("DB_HOST") ?: ($localConfig["host"] ?? "");
$username = getenv("DB_USER") ?: ($localConfig["username"] ?? "");
$password = getenv("DB_PASSWORD") ?: ($localConfig["password"] ?? "");
$database = getenv("DB_NAME") ?: ($localConfig["database"] ?? "");
$port = (int)(getenv("DB_PORT") ?: ($localConfig["port"] ?? 3306));

if (!$host || !$username || !$database) {
    error_log("Database configuration is incomplete.");
    http_response_code(500);
    exit("Database configuration is incomplete.");
}

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    http_response_code(500);
    exit("Database connection failed. Please try again later.");
}

$conn->set_charset("utf8mb4");
?>
