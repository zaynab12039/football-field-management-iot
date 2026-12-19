<?php


header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "terrain";

// Connexion à la base de données
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["success" => false, "error" => "Connexion échouée: " . $conn->connect_error]));
}

if (isset($_GET['idMatch']) && isset($_GET['score1']) && isset($_GET['score2'])) {
    $idMatch = intval($_GET['idMatch']);
    $score1 = intval($_GET['score1']);
    $score2 = intval($_GET['score2']);

    // Vérifier que le match existe dans la table matchs
    $checkMatch = $conn->prepare("SELECT * FROM matchs WHERE idMatch = ?");
    $checkMatch->bind_param("i", $idMatch);
    $checkMatch->execute();
    $resultMatch = $checkMatch->get_result();

    if ($resultMatch->num_rows === 0) {
        echo json_encode([
            "success" => false,
            "error" => "Le match avec idMatch = $idMatch n'existe pas dans la table matchs."
        ]);
        $checkMatch->close();
        $conn->close();
        exit;
    }
    $checkMatch->close();

    // Vérifier si une entrée existe dans scores
    $checkQuery = "SELECT * FROM scores WHERE idMatch = ?";
    $stmtCheck = $conn->prepare($checkQuery);
    $stmtCheck->bind_param("i", $idMatch);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result();

    if ($result->num_rows > 0) {
        // Mise à jour
        $updateQuery = "UPDATE scores SET score1 = ?, score2 = ? WHERE idMatch = ?";
        $stmtUpdate = $conn->prepare($updateQuery);
        if (!$stmtUpdate) {
            echo json_encode(["success" => false, "error" => "Erreur préparation UPDATE scores: " . $conn->error]);
            exit;
        }
        $stmtUpdate->bind_param("iii", $score1, $score2, $idMatch);
        if (!$stmtUpdate->execute()) {
            echo json_encode(["success" => false, "error" => "Erreur execution UPDATE scores: " . $stmtUpdate->error]);
            exit;
        }
        $stmtUpdate->close();
    } else {
        // Insertion
        $insertQuery = "INSERT INTO scores (idMatch, score1, score2) VALUES (?, ?, ?)";
        $stmtInsert = $conn->prepare($insertQuery);
        if (!$stmtInsert) {
            echo json_encode(["success" => false, "error" => "Erreur préparation INSERT scores: " . $conn->error]);
            exit;
        }
        $stmtInsert->bind_param("iii", $idMatch, $score1, $score2);
        if (!$stmtInsert->execute()) {
            echo json_encode(["success" => false, "error" => "Erreur execution INSERT scores: " . $stmtInsert->error]);
            exit;
        }
        $stmtInsert->close();
    }

    // Mise à jour dans matchs
    $updateMatch = "UPDATE matchs SET score1 = ?, score2 = ? WHERE idMatch = ?";
    $stmtMatch = $conn->prepare($updateMatch);
    if (!$stmtMatch) {
        echo json_encode(["success" => false, "error" => "Erreur préparation UPDATE matchs: " . $conn->error]);
        exit;
    }
    $stmtMatch->bind_param("iii", $score1, $score2, $idMatch);
    if (!$stmtMatch->execute()) {
        echo json_encode(["success" => false, "error" => "Erreur execution UPDATE matchs: " . $stmtMatch->error]);
        exit;
    }
    $stmtMatch->close();

    echo json_encode([
        "success" => true,
        "message" => "Scores mis à jour avec succès dans `scores` et `matchs`",
        "score1" => $score1,
        "score2" => $score2
    ]);

    $stmtCheck->close();
    $conn->close();

} else {
    echo json_encode([
        "success" => false,
        "error" => "Paramètres idMatch, score1 et score2 manquants"
    ]);
}
?>
