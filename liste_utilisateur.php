<?php
ob_start();
session_start();
include 'menu.php';

// Vérification si l'utilisateur est connecté et est administrateur
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    echo "Accès refusé, vous devez être administrateur.";
    exit();
}

// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$database = "terrain";
$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Traitement mise à jour utilisateur
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $idUser = intval($_POST['idUser']);
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $confirmed = isset($_POST['confirmed']) ? 1 : 0;

    $sqlUpdate = "UPDATE user SET nom='$nom', email='$email', role='$role', confirmed=$confirmed WHERE idUser=$idUser";
    mysqli_query($conn, $sqlUpdate);

    // Redirection pour éviter la resoumission du formulaire
    header("Location: liste_utilisateur.php");
    exit();
}

// Récupération des utilisateurs
$sql = "SELECT idUser, nom, email, role, confirmed FROM user";
$result = mysqli_query($conn, $sql);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Utilisateurs</title>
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
            max-width: 900px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
        }
        h3 {
            text-align: center;
            margin-bottom: 30px;
            color: #ffc107;
        }
        .user-card {
            background-color: rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        }
        .user-info {
            font-size: 16px;
            flex: 1;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }
        .user-info > div {
            min-width: 120px;
        }
        .btn-group {
            display: flex;
            gap: 10px;
        }
        .btn-warning, .btn-danger, .btn-success, .btn-secondary {
            font-size: 14px;
            white-space: nowrap;
        }
        form input[type="text"], form input[type="email"], form select {
            padding: 5px;
            border-radius: 4px;
            border: none;
            font-size: 14px;
            width: 150px;
        }
        form input[type="checkbox"] {
            transform: scale(1.3);
            margin-left: 10px;
            cursor: pointer;
        }
        form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            flex: 1;
        }
    </style>
</head>
<body>

<div class="container">
    <h3>Liste des Utilisateurs</h3>

    <?php if (count($users) > 0): ?>
        <?php foreach ($users as $user): ?>
            <div class="user-card">
                <?php if (isset($_GET['edit']) && $_GET['edit'] == $user['idUser']): ?>
                    <form method="POST" action="liste_utilisateur.php">
                        <input type="hidden" name="idUser" value="<?= $user['idUser'] ?>">
                        <div class="user-info">
                            <div><strong>ID :</strong> <?= $user['idUser'] ?></div>
                            <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required placeholder="Nom">
                            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required placeholder="Email">
                            <select name="role" required>
                                <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                            </select>
                            <label title="Confirmé">
                                <input type="checkbox" name="confirmed" <?= $user['confirmed'] == 1 ? 'checked' : '' ?>>
                                Confirmé
                            </label>
                        </div>
                        <div class="btn-group">
                            <button type="submit" name="update" class="btn btn-success btn-sm">Enregistrer</button>
                            <a href="liste_utilisateur.php" class="btn btn-secondary btn-sm">Annuler</a>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="user-info">
                        <div><strong>ID :</strong> <?= $user['idUser'] ?></div>
                        <div><strong>Nom :</strong> <?= htmlspecialchars($user['nom']) ?></div>
                        <div><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></div>
                        <div><strong>Rôle :</strong> <?= htmlspecialchars($user['role']) ?></div>
                    </div>
                    <div class="btn-group">
                        <a href="liste_utilisateur.php?edit=<?= $user['idUser'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                        <a href="supprimer_utilisateur.php?id=<?= $user['idUser'] ?>" 
                           onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');" 
                           class="btn btn-danger btn-sm">Supprimer</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align:center; color:#ccc;">Aucun utilisateur trouvé.</p>
    <?php endif; ?>

    <a href="dashboard.php" class="btn btn-custom mt-3" style="background-color:#ffc107; color:black; display:block; width: 200px; margin: 30px auto 0; font-weight: bold;">Retour à l'accueil</a>
</div>

</body>
</html>

<?php
mysqli_close($conn);
ob_end_flush();
?>
