<?php
$host = 'localhost';
$dbname = 'terrain';
$username = 'root';
$password = '';

// Connexion avec MySQLi (orienté objet)
$mysqli = new mysqli($host, $username, $password, $dbname);

// Vérification des erreurs
if ($mysqli->connect_error) {
    die("Erreur connexion DB : " . $mysqli->connect_error);
}


// Définir l'encodage des caractères (important pour les accents)
$mysqli->set_charset("utf8");
?>
