<?php
header('Content-Type: application/json');
include 'menu.php';

// Connexion
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "terrain";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["success" => false, "error" => "Connexion échouée : " . $conn->connect_error]));
}

if (isset($_GET['idMatch']) && isset($_GET['score1']) && isset($_GET['score2'])) {
    $idMatch = intval($_GET['idMatch']);
    $score1 = intval($_GET['score1']);
    $score2 = intval($_GET['score2']);

    // --- 1. Vérifie si une ligne existe déjà dans la table scores ---
    $checkQuery = "SELECT * FROM scores WHERE idMatch = ?";
    $stmtCheck = $conn->prepare($checkQuery);
    $stmtCheck->bind_param("i", $idMatch);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result();

    if ($result->num_rows > 0) {
        // Mise à jour dans la table scores
        $updateScores = "UPDATE scores SET score1 = ?, score2 = ? WHERE idMatch = ?";
        $stmtUpdateScores = $conn->prepare($updateScores);
        $stmtUpdateScores->bind_param("iii", $score1, $score2, $idMatch);
        $stmtUpdateScores->execute();
        $stmtUpdateScores->close();
    } else {
        // Insertion dans la table scores
        $insertScores = "INSERT INTO scores (idMatch, score1, score2) VALUES (?, ?, ?)";
        $stmtInsertScores = $conn->prepare($insertScores);
        $stmtInsertScores->bind_param("iii", $idMatch, $score1, $score2);
        $stmtInsertScores->execute();
        $stmtInsertScores->close();
    }

    $stmtCheck->close();
    $conn->close();

    // Résultat final
    echo json_encode([
        "success" => true,
        "message" => "Score enregistré avec succès dans la table 'scores'.",
        "score1" => $score1,
        "score2" => $score2
    ]);

} else {
    echo json_encode([
        "success" => false,
        "error" => "Paramètres manquants : idMatch, score1, score2"
    ]);
}
?>
