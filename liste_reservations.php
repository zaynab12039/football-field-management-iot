<?php
include 'connexion11.php';
include 'menu.php';

// Traitement de la mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $idMatch = $_POST['idMatch'];
    $nomMatch = $_POST['nomMatch'];
    $dateMatch = $_POST['dateMatch'];
    $heureMatch = $_POST['heureMatch'];
    $idEquipe1 = $_POST['idEquipe1'];
    $idEquipe2 = $_POST['idEquipe2'];
    $idTournoi = $_POST['idTournoi'];

    $stmt = $mysqli->prepare("UPDATE matchs SET nomMatch=?, dateMatch=?, heureMatch=?, idEquipe1=?, idEquipe2=?, idTournoi=? WHERE idMatch=?");
    $stmt->bind_param("sssiiii", $nomMatch, $dateMatch, $heureMatch, $idEquipe1, $idEquipe2, $idTournoi, $idMatch);
    $stmt->execute();
}

// Récupération des matchs
$sql = "
SELECT 
    m.idMatch, m.nomMatch, m.dateMatch, m.heureMatch,
    m.idEquipe1, m.idEquipe2, m.idTournoi,
    e1.nomEquipe AS equipe1,
    e2.nomEquipe AS equipe2,
    t.nom AS nomTournoi
FROM matchs m
JOIN equipe e1 ON m.idEquipe1 = e1.idEquipe
JOIN equipe e2 ON m.idEquipe2 = e2.idEquipe
LEFT JOIN tournoi t ON m.idTournoi = t.idTournoi
ORDER BY m.dateMatch DESC
";
$result = $mysqli->query($sql);

// Récupération des équipes et tournois
$equipes = $mysqli->query("SELECT idEquipe, nomEquipe FROM equipe")->fetch_all(MYSQLI_ASSOC);
$tournois = $mysqli->query("SELECT idTournoi, nom FROM tournoi")->fetch_all(MYSQLI_ASSOC);

// Vérifie si un ID de match est en mode édition
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des matchs réservés</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-image: url("images/terrain.jpg");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
            background-attachment: fixed;
            color: white;
        }
        .container {
            background-color: rgba(0, 0, 0, 0.75);
            padding: 30px;
            border-radius: 15px;
            margin-top: 50px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #ffc107;
        }
        table {
            background-color: rgba(52, 58, 64, 0.15);
        }
        th {
            background-color:rgb(156, 158, 159);
            color: #fff;
            text-align: center;
        }
        td {
            color: white;
            text-align: center;
        }
        .btn-sm {
            margin: 2px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Liste des matchs réservés</h2>

    <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-warning text-center">Aucun match trouvé dans la base de données.</div>
    <?php else: ?>
        <table class="table table-bordered table-hover">
            <thead>
            <tr>
                <th>Tournoi</th>
                <th>Nom du match</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Équipe 1</th>
                <th>Équipe 2</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <?php if ($editId === (int)$row['idMatch']): ?>
                    <form method="POST">
                        <input type="hidden" name="idMatch" value="<?= $row['idMatch'] ?>">
                        <tr>
                            <td>
                                <select name="idTournoi" class="form-control form-control-sm">
                                    <?php foreach ($tournois as $t): ?>
                                        <option value="<?= $t['idTournoi'] ?>" <?= $t['idTournoi'] == $row['idTournoi'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($t['nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input type="text" name="nomMatch" value="<?= htmlspecialchars($row['nomMatch']) ?>" class="form-control form-control-sm"></td>
                            <td><input type="date" name="dateMatch" value="<?= $row['dateMatch'] ?>" class="form-control form-control-sm"></td>
                            <td><input type="time" name="heureMatch" value="<?= $row['heureMatch'] ?>" class="form-control form-control-sm"></td>
                            <td>
                                <select name="idEquipe1" class="form-control form-control-sm">
                                    <?php foreach ($equipes as $e): ?>
                                        <option value="<?= $e['idEquipe'] ?>" <?= $e['idEquipe'] == $row['idEquipe1'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($e['nomEquipe']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <select name="idEquipe2" class="form-control form-control-sm">
                                    <?php foreach ($equipes as $e): ?>
                                        <option value="<?= $e['idEquipe'] ?>" <?= $e['idEquipe'] == $row['idEquipe2'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($e['nomEquipe']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <button type="submit" name="update" class="btn btn-success btn-sm">Enregistrer</button>
                                <a href="liste_reservations.php" class="btn btn-secondary btn-sm">Annuler</a>
                            </td>
                        </tr>
                    </form>
                <?php else: ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nomTournoi']) ?></td>
                        <td><?= htmlspecialchars($row['nomMatch']) ?></td>
                        <td><?= htmlspecialchars($row['dateMatch']) ?></td>
                        <td><?= htmlspecialchars($row['heureMatch']) ?></td>
                        <td><?= htmlspecialchars($row['equipe1']) ?></td>
                        <td><?= htmlspecialchars($row['equipe2']) ?></td>
                        <td>
                            <a href="?edit=<?= $row['idMatch'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                            <a href="supprimer_match.php?idMatch=<?= $row['idMatch'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Confirmer la suppression ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php endif; ?>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>