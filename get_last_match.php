<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "terrain";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "error" => "Connexion échouée"]);
    exit;
}

$result = $conn->query("SELECT idMatch FROM matchs ORDER BY idMatch DESC LIMIT 1");

if ($result && $row = $result->fetch_assoc()) {
    echo json_encode(["success" => true, "idMatch" => $row['idMatch']]);
} else {
    echo json_encode(["success" => false, "error" => "Aucun match trouvé"]);
}

$conn->close();
?>
