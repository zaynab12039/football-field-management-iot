<?php
// Connexion à la base de données
$host = 'localhost'; 
$user = 'root'; 
$password = ''; 
$database = 'terrain'; 

$conn = new mysqli($host, $user, $password, $database);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Requête pour récupérer les dernières données de température et humidité
$sql = "SELECT * FROM organisation ORDER BY date_envoi DESC LIMIT 10";
$result = $conn->query($sql);


if ($result->num_rows > 0) {
    // Récupérer les données
    $row = $result->fetch_assoc();
    echo json_encode($row);  // Retourne les données sous format JSON
} else {
    echo json_encode(array("error" => "Aucune donnée trouvée"));
}

$conn->close();
?>
