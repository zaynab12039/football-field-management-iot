<?php
header('Content-Type: application/json');

$conn = mysqli_connect("localhost", "root", "", "terrain");
if (!$conn) {
    echo json_encode(["success" => false, "message" => "Connexion échouée"]);
    exit;
}

if (!isset($_POST['score1'], $_POST['score2'], $_POST['idMatch'])) {
    echo json_encode(["success" => false, "message" => "Données manquantes"]);
    exit;
}

$score1 = intval($_POST['score1']);
$score2 = intval($_POST['score2']);
$id_match = intval($_POST['idMatch']);

// Vérifie s'il existe déjà un score pour ce match
$check_sql = "SELECT idScore FROM matchs WHERE idMatch = $idMatch";
$check_result = mysqli_query($conn, $check_sql);

if (mysqli_num_rows($check_result) > 0) {
    // Mise à jour
    $update_sql = "UPDATE matchs SET score_equipe1 = $score1, score_equipe2 = $score2 WHERE idMatch = $idMatch";
    $result = mysqli_query($conn, $update_sql);
} else {
    // Insertion
    $insert_sql = "INSERT INTO matchs (idMatch, score_equipe1, score_equipe2) VALUES ($idMatch, $score1, $score2)";
    $result = mysqli_query($conn, $insert_sql);
}

if ($result) {
    echo json_encode(["success" => true, "score1" => $score1, "score2" => $score2, "message" => "Score enregistré avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur d'enregistrement"]);
}

mysqli_close($conn);
?>
