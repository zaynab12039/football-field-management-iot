<?php
session_start();
require_once('connexion11.php'); // Connexion MySQLi

$error = "";

$mysqli = new mysqli("localhost", "root", "", "terrain");

// Vérifier la connexion
if ($mysqli->connect_error) {
    die("Erreur de connexion : " . $mysqli->connect_error);
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $passwordInput = $_POST['password'];

    // Vérifier si l'email existe dans la base de données
    $stmt = $mysqli->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Vérifier si l'utilisateur existe
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Vérifier si le mot de passe est correct
        if (password_verify($passwordInput, $user['password'])) {
            // Vérifier si le compte est confirmé
            if ($user['confirmed'] == 0 && $user['nom'] !== 'youssef') {
                $error = "Votre compte n'a pas encore été confirmé.";
            } else {
                // Créer les variables de session
                $_SESSION['user'] = $user['nom'];
                $_SESSION['id'] = $user['idUser'];
                $_SESSION['role'] = $user['role'];

                // Rediriger vers dashboard.php après la connexion
                header("Location: dashboard.php");
                exit();
            }
        } else {
            $error = "Mot de passe incorrect.";
        }
    } else {
        $error = "Email non trouvé.";
    }

    $stmt->close(); // Fermer la déclaration
}

$mysqli->close(); // Fermeture de la connexion
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css">

    <!-- Style personnalisé -->
    <style>
        body {
            background-image: url("images/foot.jpg");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
            background-attachment: fixed;
            height: 100vh;
        }

        .container {
            background-color: rgba(0, 0, 0, 0.75);
            padding: 30px;
            border-radius: 15px;
            margin-top: 80px;
            max-width: 500px;
            color: white;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
        }

        h3 {
            text-align: center;
            margin-bottom: 30px;
            color: #ffc107;
        }

        .login_btn {
            background-color: #ffc107;
            color: black;
            font-weight: bold;
        }

        .login_btn:hover {
            background-color: #e0a800;
            color: white;
        }

        .form-control {
            background-color: #f8f9fa;
        }

        .alert-danger {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h3>Connexion</h3>
    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
        </div>
        <button type="submit" name="login" class="btn btn-block login_btn">Se connecter</button>
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
