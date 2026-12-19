<?php
include 'connexion11.php';
include 'menu.php';

$idMatch = $_GET['idMatch'] ?? null;

if (!$idMatch) {
    die("ID de match invalide.");
}

// Récupérer les équipes et le nom du match
$sqlMatch = "
    SELECT 
        m.nomMatch,
        e1.idEquipe AS idEquipe1, e1.nomEquipe AS equipe1,
        e2.idEquipe AS idEquipe2, e2.nomEquipe AS equipe2
    FROM matchs m
    JOIN equipe e1 ON m.idEquipe1 = e1.idEquipe
    JOIN equipe e2 ON m.idEquipe2 = e2.idEquipe
    WHERE m.idMatch = ?
";
$stmt = $mysqli->prepare($sqlMatch);
$stmt->bind_param("i", $idMatch);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Aucun match trouvé.");
}

$match = $result->fetch_assoc();

// Récupérer les joueurs des deux équipes (nom + prénom)
$sqlJoueurs = "
    SELECT j.nomJoueur, j.prenomJoueur, j.numeroJoueur, je.idEquipe
    FROM joueur j
    JOIN joueur_equipe je ON j.idJoueur = je.idJoueur
    WHERE je.idEquipe IN (?, ?)
";
$stmtJoueurs = $mysqli->prepare($sqlJoueurs);
$stmtJoueurs->bind_param("ii", $match['idEquipe1'], $match['idEquipe2']);
$stmtJoueurs->execute();
$joueursResult = $stmtJoueurs->get_result();

$joueurs = [];
while ($j = $joueursResult->fetch_assoc()) {
    $joueurs[$j['idEquipe']][] = $j;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Les équipes du Match</title>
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
        h2, h4 {
            text-align: center;
            color: #ffc107;
        }
        .team-section {
            margin-bottom: 30px;
        }
        .list-group-item {
            background-color: #fff;
            color: #000;
            font-weight: bold;
        }
        .team-title {
            background-color: #343a40;
            color: #fff;
            padding: 10px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Les équipes du match : <?= htmlspecialchars($match['nomMatch']) ?></h2>

    <div class="row mt-4">
        <div class="col-md-6 team-section">
            <div class="team-title text-center"><?= htmlspecialchars($match['equipe1']) ?></div>
            <ul class="list-group mt-3">
                <?php foreach ($joueurs[$match['idEquipe1']] ?? [] as $joueur): ?>
                    <li class="list-group-item">
                        <?= htmlspecialchars($joueur['nomJoueur'] . ' ' . $joueur['prenomJoueur']) ?> 
                         <?= htmlspecialchars($joueur['numeroJoueur']) ?>
                    </li>
                <?php endforeach; ?>
                <?php if (empty($joueurs[$match['idEquipe1']])): ?>
                    <li class="list-group-item">Aucun joueur trouvé.</li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="col-md-6 team-section">
            <div class="team-title text-center"><?= htmlspecialchars($match['equipe2']) ?></div>
            <ul class="list-group mt-3">
                <?php foreach ($joueurs[$match['idEquipe2']] ?? [] as $joueur): ?>
                    <li class="list-group-item">
                        <?= htmlspecialchars($joueur['nomJoueur'] . ' ' . $joueur['prenomJoueur']) ?> 
                         <?= htmlspecialchars($joueur['numeroJoueur']) ?>
                    </li>
                <?php endforeach; ?>
                <?php if (empty($joueurs[$match['idEquipe2']])): ?>
                    <li class="list-group-item">Aucun joueur trouvé.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

</body>
</html>
