<?php
include('connexion11.php');

// Récupérer les données environnementales (exemple 7 derniers jours)
$sql = "SELECT date_envoi, heure_envoi, temperature, humidite FROM organisation ORDER BY date_envoi DESC, heure_envoi DESC LIMIT 500";
$result = $conn->query($sql);

// Définir les en-têtes pour téléchargement fichier CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=donnees_environnementales.csv');

// Ouvrir un flux de sortie pour écrire
$output = fopen('php://output', 'w');

// Écrire la ligne d’en-tête CSV
fputcsv($output, ['Date', 'Heure', 'Température (°C)', 'Humidité (%)']);

// Écrire les données
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [$row['date_envoi'], $row['heure_envoi'], $row['temperature'], $row['humidite']]);
    }
}
fclose($output);
$conn->close();
exit;
?>
