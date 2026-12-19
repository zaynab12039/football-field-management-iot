<?php
include 'menu.php';
require_once "connexion11.php";

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $joueursEquipe1 = $_POST['joueursEquipe1'] ?? [];
        $joueursEquipe2 = $_POST['joueursEquipe2'] ?? [];

        $nomEquipe1 = trim($_POST['nomEquipe1'] ?? '');
        $nomEquipe2 = trim($_POST['nomEquipe2'] ?? '');

        if (empty($nomEquipe1) || empty($nomEquipe2)) {
            throw new Exception("Les noms des deux équipes sont obligatoires.");
        }

        if (empty($joueursEquipe1) || empty($joueursEquipe2)) {
            throw new Exception("Chaque équipe doit avoir au moins un joueur.");
        }

        $mysqli->begin_transaction();

        // Insertion des deux équipes
        $stmtEquipe = $mysqli->prepare("INSERT INTO equipe (nomEquipe) VALUES (?)");
        $stmtEquipe->bind_param("s", $nomEquipe1);
        $stmtEquipe->execute();
        $idEquipe1 = $mysqli->insert_id;

        $stmtEquipe->bind_param("s", $nomEquipe2);
        $stmtEquipe->execute();
        $idEquipe2 = $mysqli->insert_id;

        // Insertion du match
        $stmtMatch = $mysqli->prepare("INSERT INTO matchs (idEquipe1, idEquipe2) VALUES (?, ?)");
        $stmtMatch->bind_param("ii", $idEquipe1, $idEquipe2);
        $stmtMatch->execute();
        $idMatch = $mysqli->insert_id;

        // Mise à jour dans table joueur (optionnelle)
        $stmtUpdate = $mysqli->prepare("UPDATE joueur SET idEquipe = ? WHERE idJoueur = ?");
        // Insertion dans table joueur_equipe
        $stmtInsertRelation = $mysqli->prepare("INSERT INTO joueur_equipe (idJoueur, idEquipe) VALUES (?, ?)");

        foreach ($joueursEquipe1 as $idJoueur) {
            $stmtUpdate->bind_param("ii", $idEquipe1, $idJoueur);
            $stmtUpdate->execute();

            $stmtInsertRelation->bind_param("ii", $idJoueur, $idEquipe1);
            $stmtInsertRelation->execute();
        }

        foreach ($joueursEquipe2 as $idJoueur) {
            $stmtUpdate->bind_param("ii", $idEquipe2, $idJoueur);
            $stmtUpdate->execute();

            $stmtInsertRelation->bind_param("ii", $idJoueur, $idEquipe2);
            $stmtInsertRelation->execute();
        }

        $mysqli->commit();
        $message = "Les équipes ont été créées avec succès, les joueurs affectés, et le match a été enregistré !";

    } catch (Exception $e) {
        $mysqli->rollback();
        $message = "Erreur : " . $e->getMessage();
    }
}

// Récupération de tous les joueurs
$query = "SELECT idJoueur, nomJoueur, prenomJoueur FROM joueur";
$result = $mysqli->query($query);
$joueurs = $result->fetch_all(MYSQLI_ASSOC);
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer deux équipes</title>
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
            max-width: 700px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #ffc107;
        }
        label {
            color: rgb(255, 255, 255);
            font-weight: 600;
        }
        select.form-control, input.form-control {
            background-color: #343a40;
            color: white;
            border: 1px solid rgb(255, 255, 255);
        }
        select.form-control:focus, input.form-control:focus {
            background-color: #495057;
            color: white;
            border-color: #ffc107;
            box-shadow: 0 0 8px #ffc107;
        }
        .btn-success {
            border-radius: 30px;
            background-color: #ffc107;
            border-color: #ffc107;
            color: #000;
            font-weight: 600;
            width: 100%;
            padding: 10px;
            margin-top: 20px;
        }
        .btn-success:hover {
            background-color: #e6b800;
            border-color: #e6b800;
            color: #000;
        }
        .alert-info {
            background-color: rgba(255, 193, 7, 0.9);
            color: #000;
            font-weight: 600;
            border: none;
            margin-bottom: 20px;
        }
        .joueur-tag {
            display: inline-block;
            margin: 3px 5px 3px 0;
            padding: 5px 12px;
            background-color: #ffc107;
            border-radius: 15px;
            color: #000;
            font-weight: 600;
        }
        .joueur-tag button {
            background: none;
            border: none;
            color: red;
            font-weight: bold;
            margin-left: 8px;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Créer deux équipes</h2>

    <?php if (!empty($message)) : ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" id="formEquipe">
        <div class="form-group">
            <label for="nomEquipe1">Nom de l'Équipe 1</label>
            <input type="text" class="form-control" id="nomEquipe1" name="nomEquipe1" required>
        </div>

        <div class="form-group">
            <label>Joueurs de l'Équipe 1</label>
            <select id="liste1" class="form-control">
                <option value="">-- Sélectionner un joueur --</option>
                <?php foreach ($joueurs as $j): ?>
                    <option value="<?= $j['idJoueur'] ?>">
                        <?= htmlspecialchars($j['nomJoueur'] . " " . $j['prenomJoueur']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div id="joueursEquipe1"></div>
        </div>

        <div class="form-group">
            <label for="nomEquipe2">Nom de l'Équipe 2</label>
            <input type="text" class="form-control" id="nomEquipe2" name="nomEquipe2" required>
        </div>

        <div class="form-group">
            <label>Joueurs de l'Équipe 2</label>
            <select id="liste2" class="form-control">
                <option value="">-- Sélectionner un joueur --</option>
                <?php foreach ($joueurs as $j): ?>
                    <option value="<?= $j['idJoueur'] ?>">
                        <?= htmlspecialchars($j['nomJoueur'] . " " . $j['prenomJoueur']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div id="joueursEquipe2"></div>
        </div>

        <button type="submit" class="btn btn-success">Créer les équipes</button>

        <div class="mt-3 text-center">
        <a href="liste_equipes.php" class="btn btn-secondary">Voir la liste des équipes</a>
    </div>
    </form>
</div>

<script>
    function ajouterJoueur(selectId, containerId, inputName) {
        const select = document.getElementById(selectId);
        const container = document.getElementById(containerId);
        const selectedOption = select.options[select.selectedIndex];

        if (selectedOption.value !== "") {
            const joueurId = selectedOption.value;
            const joueurNom = selectedOption.text;

            // Ne pas ajouter deux fois le même joueur
            if (container.querySelector('input[value="' + joueurId + '"]')) return;

            const div = document.createElement("div");
            div.className = "joueur-tag";
            div.innerHTML = joueurNom +
                `<input type="hidden" name="${inputName}[]" value="${joueurId}">` +
                `<button type="button" onclick="this.parentElement.remove(); updatePlayerList();">×</button>`;
            container.appendChild(div);

            select.selectedIndex = 0;
            updatePlayerList();
        }
    }

    function updatePlayerList() {
        const selectedPlayers = Array.from(document.querySelectorAll("input[type=hidden]"))
            .map(input => input.value);

        document.querySelectorAll("#liste1 option, #liste2 option").forEach(option => {
            if (option.value !== "") {
                option.disabled = selectedPlayers.includes(option.value);
            }
        });
    }

    document.getElementById("liste1").addEventListener("change", () => {
        ajouterJoueur("liste1", "joueursEquipe1", "joueursEquipe1");
    });

    document.getElementById("liste2").addEventListener("change", () => {
        ajouterJoueur("liste2", "joueursEquipe2", "joueursEquipe2");
    });

    window.onload = updatePlayerList;
</script>
</body>
</html>
