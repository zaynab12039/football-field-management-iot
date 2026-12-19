<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Gestion Terrains</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
    <h1>Administration</h1>
    <nav>
        <a href="../dashboard.php">Dashboard</a> |
        <a href="../terrains/liste.php">Terrains</a> |
        <a href="../matchs/liste.php">Matchs</a> |
        <a href="../logout.php">Déconnexion</a>
    </nav>
</header>
<main>