<?php 
include '../headerr.php'; 
require_once '../connexion11.php';

$terrains = $pdo->query("SELECT * FROM terrain")->fetchAll();
?>

<h2>Liste des Terrains</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Etat</th>
    </tr>
    <?php foreach ($terrains as $terrain): ?>
    <tr>
        <td><?= $terrain['id'] ?></td>
        <td><?= $terrain['nom_terrain'] ?></td>
        <td><?= $terrain['etat'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<a href="ajouter.php">Ajouter un nouveau terrain</a>

<?php include '../footerr.php'; ?>
