<?php
ob_start();
include 'menu.php';
require_once "connexion11.php";

$mysqli = new mysqli("localhost", "root", "", "terrain");
if ($mysqli->connect_error) {
    die("Erreur de connexion : " . $mysqli->connect_error);
}

// Traitement de la mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $nom = $mysqli->real_escape_string($_POST['nom']);
    $date = $mysqli->real_escape_string($_POST['date']);
    $mysqli->query("UPDATE tournoi SET nom='$nom', dateTournoi='$date' WHERE idTournoi=$id");
    header("Location: liste_tournois.php");
    exit();
}

// Récupération des tournois
$query = "SELECT idTournoi, nom, dateTournoi FROM tournoi";
$result = $mysqli->query($query);
$tournois = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des tournois</title>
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
            max-width: 900px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
        }
        h3 {
            text-align: center;
            margin-bottom: 30px;
            color: #ffc107;
        }
        .tournoi-card {
            background-color: rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        }
        .tournoi-info {
            font-size: 18px;
        }
        .btn-group {
            display: flex;
            gap: 10px;
        }
        .btn-warning, .btn-danger {
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">
    <h3>Liste des tournois</h3>

    <?php foreach ($tournois as $tournoi): ?>
        <div class="tournoi-card">
            <div class="tournoi-info">
                <?php if (isset($_GET['edit']) && $_GET['edit'] == $tournoi['idTournoi']): ?>
                    <form method="POST" style="display: flex; gap: 10px;">
                        <input type="hidden" name="id" value="<?= $tournoi['idTournoi'] ?>">
                        <input type="text" name="nom" value="<?= htmlspecialchars($tournoi['nom']) ?>" class="form-control form-control-sm" required>
                        <input type="date" name="date" value="<?= htmlspecialchars($tournoi['dateTournoi']) ?>" class="form-control form-control-sm" required>
                        <button type="submit" name="update" class="btn btn-success btn-sm">Enregistrer</button>
                        <a href="liste_tournois.php" class="btn btn-secondary btn-sm">Annuler</a>
                    </form>
                <?php else: ?>
                    <strong>ID :</strong> <?= $tournoi['idTournoi'] ?> &nbsp; |
                    <strong>Nom :</strong> <?= htmlspecialchars($tournoi['nom']) ?> &nbsp;
                    <strong>Date :</strong> <?= htmlspecialchars($tournoi['dateTournoi']) ?>
                <?php endif; ?>
            </div>
            <?php if (!isset($_GET['edit']) || $_GET['edit'] != $tournoi['idTournoi']): ?>
                <div class="btn-group">
                    <a href="liste_tournois.php?edit=<?= $tournoi['idTournoi'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="supprimer_tournoi.php?id=<?= $tournoi['idTournoi'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer ce tournoi ?');">Supprimer</a>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>

<?php
$mysqli->close();
ob_end_flush();
?>
