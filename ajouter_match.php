<?php
include('headerr.php');
require_once('connexion11.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nomMatch = $_POST["nom_match"] ?? '';
    $dateMatch = $_POST["date_match"] ?? '';
    $heureMatch = $_POST["heure_match"] ?? '';

    if ($nomMatch && $dateMatch && $heureMatch) {
        // 1. Insertion du match
        $sql = "INSERT INTO matchs (nom, date, heure) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nomMatch, $dateMatch, $heureMatch);

        if ($stmt->execute()) {
            // Récupérer l'id du match inséré
            $idMatch = $conn->insert_id;

            // 2. Insertion des scores initialisés à 0 pour ce match
            $sqlScores = "INSERT INTO scores (idMatch, score1, score2) VALUES (?, 0, 0)";
            $stmtScores = $conn->prepare($sqlScores);
            $stmtScores->bind_param("i", $idMatch);
            $stmtScores->execute();
            $stmtScores->close();

            echo "<p style='color:green;'>Match ajouté avec succès et scores initialisés !</p>";
        } else {
            echo "<p style='color:red;'>Erreur lors de l'ajout du match : " . $stmt->error . "</p>";
        }

        $stmt->close();
    } else {
        echo "<p style='color:red;'>Veuillez remplir tous les champs.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un match</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Ajouter un match</h2>
        <form method="POST">
            <label>Nom du match :</label>
            <input type="text" name="nom_match" required><br><br>
            
            <label>Date du match :</label>
            <input type="date" name="date_match" required><br><br>
            
            <label>Heure du match :</label>
            <input type="time" name="heure_match" required><br><br>
            
            <button type="submit">Ajouter</button>
        </form>
    </div>
</body>
</html>
