
<?php
header('Content-Type: application/json; charset=utf-8');

// Database configuration from environment variables
$host = getenv('DB_HOST');
$db   = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASS');
if ($pass === false) {
    $pass = '';
}

if (!$host || !$db || !$user) {
    http_response_code(500);
    echo json_encode(['error' => 'Database configuration missing']);
    exit;
}

// Validate required parameters
$required = [
    'latitude', 'longitude', 'speed',
    'altitude', 'timestamp', 'date_utc'
];

foreach ($required as $parameter) {
    if (!isset($_GET[$parameter]) || $_GET[$parameter] === '') {
        http_response_code(400);
        echo json_encode(['error' => "Missing parameter: $parameter"]);
        exit;
    }
}

$latitude  = $_GET['latitude'];
$longitude = $_GET['longitude'];
$speed     = $_GET['speed'];
$altitude  = $_GET['altitude'];
$timestamp = $_GET['timestamp'];
$date_utc  = $_GET['date_utc'];

// Validate coordinates
if (!is_numeric($latitude) || !is_numeric($longitude) ||
    (float)$latitude < -90 || (float)$latitude > 90 ||
    (float)$longitude < -180 || (float)$longitude > 180) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid GPS coordinates']);
    exit;
}

// Validate numeric measurements
if (!is_numeric($speed) || !is_numeric($altitude) ||
    !is_finite((float)$speed) || !is_finite((float)$altitude)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid speed or altitude']);
    exit;
}

// Validate UTC time (HH:MM:SS)
if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d:[0-5]\d$/', $timestamp)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid UTC time']);
    exit;
}

// Validate UTC date (YYYY-MM-DD)
$date = DateTime::createFromFormat('!Y-m-d', $date_utc);

if (!$date || $date->format('Y-m-d') !== $date_utc) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid UTC date']);
    exit;
}

// Connect to database
$port = (int)(getenv('DB_PORT') ?: 3306);
$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

$conn->set_charset('utf8mb4');

// Prepared statement prevents SQL injection
$stmt = $conn->prepare(
    "INSERT INTO gps_data
    (latitude, longitude, speed, altitude, timestamp_utc, date_utc)
    VALUES (?, ?, ?, ?, ?, ?)"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Database operation failed']);
    $conn->close();
    exit;
}

$lat = (string)$latitude;
$lon = (string)$longitude;
$spd = (float)$speed;
$alt = (float)$altitude;

$stmt->bind_param(
    'ssddss',
    $lat, $lon, $spd, $alt, $timestamp, $date_utc
);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'GPS data inserted']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'GPS data insertion failed']);
}

$stmt->close();
$conn->close();
?>
