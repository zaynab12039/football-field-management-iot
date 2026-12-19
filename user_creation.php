<?php
ob_start(); 
session_start();
require_once('connexion11.php');
include 'menu.php';

// Vérifier si l'utilisateur est connecté et si c'est un administrateur
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

if (isset($_POST['create_user'])) {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Vérifier si l'email existe déjà
    $stmt = $mysqli->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "Cet email est déjà utilisé.";
    } else {
        // Hachage du mot de passe
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insertion de l'utilisateur
        $stmt = $mysqli->prepare("INSERT INTO user (nom, email, password, role, confirmed) VALUES (?, ?, ?, ?, 1)");
        $stmt->bind_param("ssss", $nom, $email, $hashedPassword, $role);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $success = "Utilisateur créé avec succès!";
        } else {
            $error = "Erreur lors de la création de l'utilisateur.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Création d'un utilisateur</title>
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
            font-weight: bold;
        }

        .form-control {
            border-radius: 8px;
        }

        .btn-primary {
            background-color: #ffc107;
            border: none;
        }

        .btn-primary:hover {
            background-color: #e0a800;
        }

        .btn-secondary {
            margin-top: 10px;
        }

        .alert {
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Création d'un utilisateur</h2>

    <form method="POST">
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" name="nom" id="nom" placeholder="Nom complet" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email" placeholder="Email de l'utilisateur" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Mot de passe" required>
        </div>

        <div class="mb-3">
            <label for="role" class="form-label">Rôle</label>
            <select class="form-control" name="role" id="role" required>
                <option value="user">Utilisateur</option>
                <option value="admin">Administrateur</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-100" name="create_user">Créer l'utilisateur</button>
    </form>

    <?php if (isset($error)) { echo "<div class='alert alert-danger mt-3'>$error</div>"; } ?>
    <?php if (isset($success)) { echo "<div class='alert alert-success mt-3'>$success</div>"; } ?>

    <div class="mt-3 text-center">
        <a href="liste_utilisateur.php" class="btn btn-secondary">Voir la liste des utilisateurs</a>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
