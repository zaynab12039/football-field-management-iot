<?php
ob_start(); // Active le tampon de sortie

include 'menu.php';
require_once "connexion11.php";

// Connexion MySQLi
$mysqli = new mysqli("localhost", "root", "", "terrain");
if ($mysqli->connect_error) {
    die("Erreur de connexion : " . $mysqli->connect_error);
}

// Traitement de la mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $nom = $mysqli->real_escape_string($_POST['nom']);
    $prenom = $mysqli->real_escape_string($_POST['prenom']);

    $mysqli->query("UPDATE joueur SET nomJoueur='$nom', prenomJoueur='$prenom' WHERE idJoueur=$id");
    header("Location: liste_joueur.php");
    exit();
}

// Récupération des joueurs
$query = "SELECT idJoueur, nomJoueur, prenomJoueur FROM joueur";
$result = $mysqli->query($query);
$joueurs = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des joueurs</title>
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
        .joueur-card {
            background-color: rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        }
        .joueur-info {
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
    <h3>Liste des joueurs</h3>

    <?php foreach ($joueurs as $joueur): ?>
        <div class="joueur-card">
            <div class="joueur-info">
                <?php if (isset($_GET['edit']) && $_GET['edit'] == $joueur['idJoueur']): ?>
                    <form method="POST" style="display: flex; gap: 10px;">
                        <input type="hidden" name="id" value="<?= $joueur['idJoueur'] ?>">
                        <input type="text" name="nom" value="<?= htmlspecialchars($joueur['nomJoueur']) ?>" class="form-control form-control-sm" required>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($joueur['prenomJoueur']) ?>" class="form-control form-control-sm" required>
                        <button type="submit" name="update" class="btn btn-success btn-sm">Enregistrer</button>
                        <a href="liste_joueur.php" class="btn btn-secondary btn-sm">Annuler</a>
                    </form>
                <?php else: ?>
                    <strong>ID :</strong> <?= $joueur['idJoueur'] ?> &nbsp; |
                    <strong>Nom :</strong> <?= htmlspecialchars($joueur['nomJoueur']) ?> &nbsp;
                    <strong>Prénom :</strong> <?= htmlspecialchars($joueur['prenomJoueur']) ?>
                <?php endif; ?>
            </div>
            <?php if (!isset($_GET['edit']) || $_GET['edit'] != $joueur['idJoueur']): ?>
                <div class="btn-group">
                    <a href="liste_joueur.php?edit=<?= $joueur['idJoueur'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="supprimer_joueur.php?id=<?= $joueur['idJoueur'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer ce joueur ?');">Supprimer</a>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

</div>

</body>
</html>

<?php
$mysqli->close();
ob_end_flush(); // Vide le tampon de sortie
?>
