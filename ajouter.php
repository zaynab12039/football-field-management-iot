<?php 
include '../headerr.php'; 
require_once '../connexion11.php';

if (isset($_POST['ajouter'])) {
    $nom = $_POST['nom'];
    $etat = $_POST['etat'];

    $stmt = $pdo->prepare("INSERT INTO terrain (nom_terrain, etat) VALUES (?, ?)");
    $stmt->execute([$nom, $etat]);

    echo "Terrain ajouté avec succès.";
}
?>

<h2>Ajouter un Terrain</h2>
<form method="POST">
    <input type="text" name="nom" placeholder="Nom du terrain" required><br>
    <select name="etat">
        <option value="libre">Libre</option>
        <option value="réservé">Réservé</option>
        <option value="maintenance">Maintenance</option>
    </select><br>
    <button type="submit" name="ajouter">Ajouter</button>
</form>

<?php include '../footerr.php'; ?>
