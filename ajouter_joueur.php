<?php
include 'menu.php';
require_once "connexion11.php";

$message = "";

// Connexion à la base de données avec MySQLi
$mysqli = new mysqli("localhost", "root", "", "terrain");

// Vérifier la connexion
if ($mysqli->connect_error) {
    die("Erreur de connexion : " . $mysqli->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);

    if (!empty($nom) && !empty($prenom)) {
        try {
            $stmt = $mysqli->prepare("INSERT INTO joueur (nomJoueur, prenomJoueur) VALUES (?, ?)");
            $stmt->bind_param("ss", $nom, $prenom);

            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $message = " Joueur ajouté avec succès !";
            } else {
                $message = " Erreur lors de l'ajout du joueur.";
            }

            $stmt->close();
        } catch (Exception $e) {
            $message = "Erreur : " . $e->getMessage();
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}

$mysqli->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un joueur</title>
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
            color: white;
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
            text-align: center;
        }
        input.form-control {
            background-color: #343a40;
            color: white;
            border: 1px solid rgb(255, 255, 255);
            border-radius: 5px;
        }
        input.form-control:focus {
            background-color: #495057;
            color: white;
            border-color: #ffc107;
            box-shadow: 0 0 8px #ffc107;
        }
    </style>
</head>
<body>
<div class="container">
    <h3>Ajouter un joueur</h3>

    <?php if (!empty($message)) : ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" placeholder="Entrez le nom" required>
        </div>
        <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" placeholder="Entrez le prénom" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block mt-4">Ajouter</button>
<div class="mt-3 text-center">
        <a href="liste_joueur.php" class="btn btn-secondary">Voir la liste des joueurs</a>
    </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
