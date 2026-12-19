<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "terrain";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Erreur DB: " . $conn->connect_error);
}

function convertGPS($lat, $lon) {
    $x = ($lon - 10.585) * 100000;
    $y = (35.745 - $lat) * 100000;
    return [$y, $x];
}

$sql = "SELECT latitude, longitude, speed, timestamp_utc, date_utc FROM gps_data WHERE idJoueur = 1 AND latitude != 0 AND longitude != 0 ORDER BY id ASC";
$result = $conn->query($sql);

$data = array();
while ($row = $result->fetch_assoc()) {
    list($y, $x) = convertGPS($row['latitude'], $row['longitude']);
    $data[] = [
        'x' => $x,
        'y' => $y,
        'speed' => isset($row['speed']) ? floatval($row['speed']) : 0,
        'timestamp' => $row['timestamp_utc'],  // Ajout du timestamp ici
        'datestamp' => $row['date_utc']  

    ];
}

header('Content-Type: application/json');
echo json_encode($data);

$conn->close();
?>
