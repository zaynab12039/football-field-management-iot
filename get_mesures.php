<?php
$host = 'localhost';
$db   = 'terrain';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$sql = "SELECT temperature, humidite, date_envoi, heure_envoi FROM organisation ORDER BY date_envoi DESC, heure_envoi DESC LIMIT 50";
$result = $conn->query($sql);

$mesures = [];
while($row = $result->fetch_assoc()) {
    $mesures[] = [
        'temp' => floatval($row['temperature']),
        'hum' => floatval($row['humidite']),
        'datetime' => $row['date_envoi'] . ' ' . $row['heure_envoi']
    ];
}

header('Content-Type: application/json');
echo json_encode($mesures);
$conn->close();
?>
