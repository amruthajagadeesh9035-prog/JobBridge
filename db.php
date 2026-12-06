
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

$sslEnabled = strtolower(getenv("DB_SSL") ?: ($localConfig["ssl"] ?? "false")) === "true";
$caPath = getenv("DB_SSL_CA") ?: ($localConfig["ssl_ca"] ?? "");

if (!$host || !$username || !$database) {
    error_log("Database configuration is incomplete.");
    http_response_code(500);
    exit("Database configuration is incomplete.");
}

if ($sslEnabled) {
    // Use the operating system's trusted CA bundle if no path is supplied.
    if (!$caPath && file_exists("/etc/ssl/certs/ca-certificates.crt")) {
        $caPath = "/etc/ssl/certs/ca-certificates.crt";
    }

    if (!$caPath || !is_file($caPath)) {
        error_log("Database SSL CA certificate is missing.");
        http_response_code(500);
        exit("Database SSL certificate is not configured.");
    }

    $conn = mysqli_init();

    if (defined("MYSQLI_OPT_SSL_VERIFY_SERVER_CERT")) {
        $conn->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
    }

    $conn->ssl_set(null, null, $caPath, null, null);

    $connected = $conn->real_connect(
        $host,
        $username,
        $password,
        $database,
        $port,
        null,
        MYSQLI_CLIENT_SSL
    );

    if (!$connected) {
        error_log("Secure database connection failed: " . $conn->connect_error);
        http_response_code(500);
        exit("Database connection failed. Please try again later.");
    }
} else {
    $conn = new mysqli($host, $username, $password, $database, $port);

    if ($conn->connect_error) {
        error_log("Database connection failed: " . $conn->connect_error);
        http_response_code(500);
        exit("Database connection failed. Please try again later.");
    }
}

$conn->set_charset("utf8mb4");
?>
