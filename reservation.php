<?php
include 'menu.php';
require_once "connexion11.php";
$message = "";
$idMatch = null;

// Récupération des données nécessaires
$resultEquipe1 = $mysqli->query("SELECT idEquipe, nomEquipe FROM equipe") or die("Erreur de récupération des équipes 1 : " . $mysqli->error);
$equipes1 = $resultEquipe1->fetch_all(MYSQLI_ASSOC);

$resultEquipe2 = $mysqli->query("SELECT idEquipe, nomEquipe FROM equipe") or die("Erreur de récupération des équipes 2 : " . $mysqli->error);
$equipes2 = $resultEquipe2->fetch_all(MYSQLI_ASSOC);


$resultTournois = $mysqli->query("SELECT idTournoi, nom FROM tournoi") or die("Erreur de récupération des tournois : " . $mysqli->error);
$tournois = $resultTournois->fetch_all(MYSQLI_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mysqli->begin_transaction();
    try {
        $idTournoi = $_POST['idTournoi'];
        $nomMatch = $_POST['nomMatch'];
        $dateMatch = $_POST['dateMatch'];
        $heureMatch = $_POST['heureMatch'];
        $idEquipe1 = $_POST['idEquipe1'];
        $idEquipe2 = $_POST['idEquipe2'];

        // Vérification : empêcher qu'une équipe joue contre elle-même
        if ($idEquipe1 == $idEquipe2) {
            throw new Exception("L'équipe 1 et l'équipe 2 doivent être différentes.");
        }

        // Insertion du match avec les deux équipes
        $stmt = $mysqli->prepare("INSERT INTO matchs (nomMatch, dateMatch, heureMatch, idTournoi, idEquipe1, idEquipe2) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiii", $nomMatch, $dateMatch, $heureMatch, $idTournoi, $idEquipe1, $idEquipe2);
        $stmt->execute();
        $idMatch = $mysqli->insert_id;

        // Insertion des scores par défaut (0-0)
        $stmtScore = $mysqli->prepare("INSERT INTO scores (idMatch, score1, score2) VALUES (?, 0, 0)");
        $stmtScore->bind_param("i", $idMatch);
        $stmtScore->execute();

        $mysqli->commit();
        $message = "Match réservé avec succès !";

    } catch (Exception $e) {
        $mysqli->rollback();
        $message = "Erreur : " . $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réservation de tournoi</title>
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
            max-width: 600px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
        }
        h3 {
            text-align: center;
            margin-bottom: 30px;
            color: #ffc107;
        }
        label {
            color:rgb(255, 255, 255);
            font-weight: 600;
        }
        .btn-primary {
            border-radius: 30px;
            background-color: #ffc107;
            border-color: #ffc107;
            color: #000;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #e6b800;
            border-color: #e6b800;
            color: #000;
        }
        .alert-info {
            background-color: rgba(255, 193, 7, 0.9);
            color: #000;
            font-weight: 600;
            border: none;
        }
        .btn-success {
            border-radius: 30px;
            font-weight: 600;
        }
        select.form-control, input.form-control {
            background-color: #343a40;
            color: white;
            border: 1px solidrgb(255, 255, 255);
        }
        select.form-control:focus, input.form-control:focus {
            background-color: #495057;
            color: white;
            border-color: #ffc107;
            box-shadow: 0 0 8px #ffc107;
        }
    </style>
</head>
<body>
<div class="container">
    <h3>Réserver un tournoi</h3>

    <?php if (!empty($message)) : ?>
        <div class="alert alert-info text-center"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if (!empty($idMatch)): ?>
        <div class="text-center mb-3">
            <a href="enregistrer_score.php?idMatch=<?= $idMatch ?>&score1=0&score2=0" class="btn btn-success">
                Enregistrer les scores de ce match
            </a>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Tournoi</label>
            <select name="idTournoi" class="form-control" required>
                <?php foreach ($tournois as $tournoi): ?>
                    <option value="<?= $tournoi['idTournoi'] ?>"><?= htmlspecialchars($tournoi['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Nom du match</label>
            <input type="text" name="nomMatch" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Date du match</label>
            <input type="date" name="dateMatch" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Heure du match</label>
            <input type="time" name="heureMatch" class="form-control" required>
        </div>

        <div class="form-group">
    <label>Équipe 1</label>
    <select name="idEquipe1" class="form-control" required>
        <?php foreach ($equipes1 as $equipe): ?>
            <option value="<?= $equipe['idEquipe'] ?>"><?= htmlspecialchars($equipe['nomEquipe']) ?></option>
        <?php endforeach; ?>
    </select>
</div>


        <div class="form-group">
    <label>Équipe 2</label>
    <select name="idEquipe2" class="form-control" required>
        <?php foreach ($equipes2 as $equipe): ?>
            <option value="<?= $equipe['idEquipe'] ?>"><?= htmlspecialchars($equipe['nomEquipe']) ?></option>
        <?php endforeach; ?>
    </select>
</div>


        <button type="submit" class="btn btn-primary btn-block mt-4">Confirmer la réservation</button>


   <div class="mt-3 text-center">
        <a href="liste_reservations.php" class="btn btn-secondary">Voir la liste des réservations</a>
    </div>
</div>
    </form>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
