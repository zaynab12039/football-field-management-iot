<?php
include 'connexion11.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idJoueur = $_POST['idJoueur'] ?? null;
    $idEquipe = $_POST['idEquipe'] ?? null;

    if ($idJoueur && $idEquipe) {
        $sql = "INSERT INTO joueur_equipe (idJoueur, idEquipe) VALUES (?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ii", $idJoueur, $idEquipe);
        if ($stmt->execute()) {
            echo "Association joueur-équipe enregistrée avec succès.";
        } else {
            echo "Erreur lors de l'insertion : " . $mysqli->error;
        }
    } else {
        echo "Veuillez sélectionner un joueur et une équipe.";
    }
}

// Récupérer la liste des joueurs
$joueurs = $mysqli->query("SELECT idJoueur, nomJoueur FROM joueur")->fetch_all(MYSQLI_ASSOC);

// Récupérer la liste des équipes
$equipes = $mysqli->query("SELECT idEquipe, nomEquipe FROM equipe")->fetch_all(MYSQLI_ASSOC);
?>

<form method="post">
    <label for="idJoueur">Joueur :</label>
    <select name="idJoueur" id="idJoueur" required>
        <option value="">-- Sélectionner un joueur --</option>
        <?php foreach ($joueurs as $joueur): ?>
            <option value="<?= $joueur['idJoueur'] ?>"><?= htmlspecialchars($joueur['nomJoueur']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="idEquipe">Équipe :</label>
    <select name="idEquipe" id="idEquipe" required>
        <option value="">-- Sélectionner une équipe --</option>
        <?php foreach ($equipes as $equipe): ?>
            <option value="<?= $equipe['idEquipe'] ?>"><?= htmlspecialchars($equipe['nomEquipe']) ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Associer</button>
</form>
