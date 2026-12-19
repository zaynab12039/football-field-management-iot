<?php
$host = 'localhost';
$db   = 'terrain';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erreur de connexion: " . $conn->connect_error);
}

if (isset($_GET['score1']) && isset($_GET['score2'])) {
    $score1 = intval($_GET['score1']);
    $score2 = intval($_GET['score2']);

    $sql = "INSERT INTO scores (score1, score2) VALUES ($score1, $score2)";

    if ($conn->query($sql) === TRUE) {
        echo "OK";
    } else {
        echo "Erreur SQL: " . $conn->error;
    }
} else {
    echo "Paramètres manquants";
}

$conn->close();
?>
