<?php
include 'menu.php';
require_once "connexion11.php";

// Traitement de la modification (si formulaire soumis)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idEquipe'])) {
    $idEquipe = $_POST['idEquipe'];
    $nomEquipe = $_POST['nomEquipe'];
    $joueursSelectionnes = isset($_POST['joueurs']) ? $_POST['joueurs'] : [];

    $stmt = $mysqli->prepare("UPDATE equipe SET nomEquipe = ? WHERE idEquipe = ?");
    $stmt->bind_param("si", $nomEquipe, $idEquipe);
    $stmt->execute();
    $stmt->close();

    $stmt = $mysqli->prepare("DELETE FROM joueur_equipe WHERE idEquipe = ?");
    $stmt->bind_param("i", $idEquipe);
    $stmt->execute();
    $stmt->close();

    if (!empty($joueursSelectionnes)) {
        $stmt = $mysqli->prepare("INSERT INTO joueur_equipe (idEquipe, idJoueur) VALUES (?, ?)");
        foreach ($joueursSelectionnes as $idJoueur) {
            $stmt->bind_param("ii", $idEquipe, $idJoueur);
            $stmt->execute();
        }
        $stmt->close();
    }
}

// Récupération des équipes
$query = "
    SELECT e.idEquipe, e.nomEquipe, e.type, j.idJoueur, j.nomJoueur, j.prenomJoueur
    FROM equipe e
    LEFT JOIN joueur_equipe je ON je.idEquipe = e.idEquipe
    LEFT JOIN joueur j ON j.idJoueur = je.idJoueur
    ORDER BY e.idEquipe DESC, j.nomJoueur
";

$result = $mysqli->query($query);
if (!$result) {
    die("Erreur SQL : " . $mysqli->error);
}

$equipes = [];
while ($row = $result->fetch_assoc()) {
    $idEquipe = $row['idEquipe'];
    if (!isset($equipes[$idEquipe])) {
        $equipes[$idEquipe] = [
            'nomEquipe' => $row['nomEquipe'],
            'type' => $row['type'],
            'joueurs' => [],
            'idsJoueurs' => []
        ];
    }
    if (!empty($row['nomJoueur'])) {
        $nomComplet = trim($row['prenomJoueur'] . ' ' . $row['nomJoueur']);
        $equipes[$idEquipe]['joueurs'][] = $nomComplet;
        $equipes[$idEquipe]['idsJoueurs'][] = $row['idJoueur'];
    }
}

$joueursDisponibles = [];
$resJ = $mysqli->query("SELECT idJoueur, nomJoueur, prenomJoueur FROM joueur ORDER BY nomJoueur");
while ($j = $resJ->fetch_assoc()) {
    $joueursDisponibles[$j['idJoueur']] = trim($j['prenomJoueur'] . ' ' . $j['nomJoueur']);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Équipes</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome CDN pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-papbZCu7rlo+HwlFo8E7lPlMwveDPhc9Y0vIEe4X5M+uRzYED+i7CnTOCMzqE4tce4o6Bf9YyVFIq8Wqyp4Mw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
        }
        h2 {
            color: #ffc107;
            text-align: center;
            margin-bottom: 30px;
        }
        .card {
            background-color: rgba(255, 255, 255, 0.24);
            margin-bottom: 20px;
            border: 1px  rgba(255, 255, 255, 0) solid;
            border-radius: 10px;
            
        }
        .card-header {
            background-color: rgba(255, 255, 255, 0.73);
            color: black;
            font-weight: bold;
            padding: 10px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-body {
            display: none;
        }
        .card-body.show {
            display: block;
        }
        .form-section, .joueurs-section {
            color: white;
        }
        ul {
            list-style: none;
            padding-left: 0;
        }
        .btn-icon {
            color: black;
            background-color:rgb(201, 179, 39); /* vert bootstrap */
            border: none;
            padding: 5px 8px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1rem;
            margin-left: 5px;
            transition: background-color 0.3s;
        }
        .btn-icon.delete {
            background-color: #dc3545; /* rouge bootstrap */
        }
        .btn-icon:hover {
            opacity: 0.8;
        }
    </style>
    <script>
        function toggleJoueurs(id) {
            const form = document.getElementById('form_' + id);
            const joueurs = document.getElementById('joueurs_' + id);
            form.classList.remove('show');
            joueurs.classList.toggle('show');
        }

        function toggleForm(id) {
            const joueurs = document.getElementById('joueurs_' + id);
            const form = document.getElementById('form_' + id);
            joueurs.classList.remove('show');
            form.classList.toggle('show');
        }
    </script>
</head>
<body>
<div class="container">
    <h2>Liste des Équipes Créées</h2>
    <div class="row">
        <?php if (empty($equipes)): ?>
            <div class="col-12 text-center text-warning">Aucune équipe trouvée.</div>
        <?php else: ?>
            <?php foreach ($equipes as $idEquipe => $equipe): ?>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <span onclick="toggleJoueurs(<?= $idEquipe ?>)" style="flex-grow:1; cursor:pointer;">
                                <?= htmlspecialchars($equipe['type']) ?>  <?= htmlspecialchars($equipe['nomEquipe']) ?>
                            </span>
                            <span>
                                <!-- Bouton modifier (crayon) -->
                                <button class="btn-icon" title="Modifier" onclick="toggleForm(<?= $idEquipe ?>)">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <!-- Bouton supprimer (poubelle) -->
                                <a href="supprimer_equipe.php?id=<?= $idEquipe ?>" class="btn-icon delete" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette équipe ?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </span>
                        </div>

                        <!-- Section liste des joueurs -->
                        <div class="card-body joueurs-section" id="joueurs_<?= $idEquipe ?>">
                            <h6>Joueurs :</h6>
                            <ul>
                                <?php foreach ($equipe['joueurs'] as $joueur): ?>
                                    <li><?= htmlspecialchars($joueur) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <!-- Section formulaire de modification -->
                        <div class="card-body form-section" id="form_<?= $idEquipe ?>">
                            <form method="post">
                                <input type="hidden" name="idEquipe" value="<?= $idEquipe ?>">
                                <div class="form-group">
                                    <label>Nom de l'équipe</label>
                                    <input type="text" name="nomEquipe" class="form-control" value="<?= htmlspecialchars($equipe['nomEquipe']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Joueurs</label><br>
                                    <?php foreach ($joueursDisponibles as $idJoueur => $nom): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="joueurs[]" value="<?= $idJoueur ?>"
                                                <?= in_array($idJoueur, $equipe['idsJoueurs']) ? 'checked' : '' ?>>
                                            <label class="form-check-label"><?= htmlspecialchars($nom) ?></label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <button type="submit" class="btn btn-success btn-sm">Enregistrer</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
