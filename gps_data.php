<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "terrain";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

$result = $conn->query("SELECT latitude, longitude FROM gps_data WHERE latitude != 0 AND longitude != 0");

$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = [(float)$row["latitude"], (float)$row["longitude"]];
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($data);
?>
