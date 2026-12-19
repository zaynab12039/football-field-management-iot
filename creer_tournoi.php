<?php
include 'menu.php';
include 'connexion11.php';

$message = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $date = $_POST['date'];

    if (!empty($nom) && !empty($date)) {
        $stmt = $mysqli->prepare("INSERT INTO tournoi (nom, dateTournoi) VALUES (?, ?)");
        $stmt->bind_param("ss", $nom, $date);

        if ($stmt->execute()) {
            $message = "✅ Tournoi créé avec succès.";
        } else {
            $message = "❌ Erreur lors de la création du tournoi.";
        }

        $stmt->close();
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un Tournoi</title>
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
        select.form-control, input.form-control {
            background-color: #343a40;
            color: white;
            border: 1px solid white;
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
    <h3>Créer un nouveau tournoi</h3>

    <?php if (!empty($message)) : ?>
        <div class="alert alert-info text-center"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Nom du tournoi</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Date du tournoi</label>
            <input type="date" name="date" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block mt-4">Créer</button>
    <div class="mt-3 text-center">
        <a href="liste_tournois.php" class="btn btn-secondary">Voir la liste des tournois</a>
    </div>
    </form>

</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
