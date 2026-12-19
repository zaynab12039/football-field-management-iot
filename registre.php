<?php
session_start();
require_once('connexion11.php');

if (isset($_POST['register'])) {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM user WHERE email = :email");
    $stmt->execute(['email' => $email]);

    if ($stmt->rowCount() > 0) {
        $error = "Cet email est déjà utilisé.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO user (nom, email, password, role, confirmed) 
                               VALUES (:nom, :email, :password, 'user', 0)");
        $stmt->execute([
            'nom' => $nom,
            'email' => $email,
            'password' => $hashedPassword
        ]);

        $success = "Inscription réussie ! En attente de confirmation.";
        // Rediriger vers la page de connexion après 2 secondes
        header("Refresh: 2; url=login.php");
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
</head>
<body>
<div class="container">
    <h2 class="mt-5">Inscription</h2>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <input type="text" name="nom" class="form-control" placeholder="Nom" required>
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
        </div>
        <button type="submit" name="register" class="btn btn-primary">S'inscrire</button>
    </form>

    <?php
    if (isset($error)) {
        echo "<p style='color:red;' class='mt-3'>$error</p>";
    }
    if (isset($success)) {
        echo "<p style='color:green;' class='mt-3'>$success</p>";
    }
    ?>
</div>
</body>
</html>
