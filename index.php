<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Page d'accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
</head>
<body class="container mt-5">

    <h1 class="mb-4">Bienvenue sur la plateforme</h1>

    <?php if (isset($_SESSION['user'])): ?>
        <p>Bonjour, <strong><?= $_SESSION['user'] ?></strong> !</p>
        <p><a href="dashboard.php" class="btn btn-success">Accéder au tableau de bord</a></p>
        <p><a href="logout.php" class="btn btn-danger">Se déconnecter</a></p>
    <?php else: ?>
        <p><a href="login.php" class="btn btn-secondary">Connexion</a></p>     
    <?php endif; ?>

</body>
</html>
