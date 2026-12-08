
<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Load local database configuration
$localConfigFile = __DIR__ . "/db.local.php";
$localConfig = [];

if (file_exists($localConfigFile)) {
    $localConfig = require $localConfigFile;
}

// Read database settings
$host = getenv("DB_HOST") ?: ($localConfig["host"] ?? "");
$username = getenv("DB_USER") ?: ($localConfig["username"] ?? "");
$password = getenv("DB_PASSWORD") ?: ($localConfig["password"] ?? "");
$database = getenv("DB_NAME") ?: ($localConfig["database"] ?? "");
$port = (int)(getenv("DB_PORT") ?: ($localConfig["port"] ?? 4000));

// Correctly interpret Boolean or text SSL settings
$sslValue = getenv("DB_SSL");

if ($sslValue === false || $sslValue === "") {
    $sslValue = $localConfig["ssl"] ?? false;
}

$sslEnabled = filter_var($sslValue, FILTER_VALIDATE_BOOLEAN);

// Read CA certificate path
$caPath = getenv("DB_SSL_CA") ?: ($localConfig["ssl_ca"] ?? "");

if (!$caPath) {
    $caPath = __DIR__ . "/isrgrootx1.pem";
}

// Validate configuration
if (!$host || !$username || !$database || !$password) {
    error_log("Database configuration is incomplete.");
    http_response_code(500);
    exit("Database configuration is incomplete.");
}

// Never connect to TiDB without SSL
if (!$sslEnabled) {
    error_log("SSL is disabled. Secure database connection required.");
    http_response_code(500);
    exit("Secure database connection is required.");
}

if (!is_file($caPath)) {
    error_log("Database CA certificate not found.");
    http_response_code(500);
    exit("Database CA certificate is missing.");
}

try {
    $conn = mysqli_init();

    $conn->options(
        MYSQLI_OPT_SSL_VERIFY_SERVER_CERT,
        true
    );

    $conn->ssl_set(
        null,
        null,
        $caPath,
        null,
        null
    );

    $conn->real_connect(
        $host,
        $username,
        $password,
        $database,
        $port,
        null,
        MYSQLI_CLIENT_SSL
    );

    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    error_log("Secure TiDB connection failed: " . $e->getMessage());
    http_response_code(500);
    exit("Database connection failed. Please check your configuration.");
}
?>
