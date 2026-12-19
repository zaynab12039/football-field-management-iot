<?php
$host = 'localhost';
$db   = 'terrain';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erreur de connexion: " . $conn->connect_error);
}

// Vérifier si les paramètres sont bien envoyés
if (isset($_GET['temperature']) && isset($_GET['humidity'])) {
    $temperature = floatval($_GET['temperature']);
    $humidity = floatval($_GET['humidity']);
    
    if (!empty($temperature) && !empty($humidity)) {
        $date = date('Y-m-d');
        $heure = date('H:i:s');
        $datetime_now = date('Y-m-d H:i:s');

        // Vérifier la dernière heure enregistrée
        $result = $conn->query("SELECT date_envoi, heure_envoi FROM organisation ORDER BY id DESC LIMIT 1");

        $ajouter_donnee = true;

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $dernier_datetime = $row['date_envoi'] . ' ' . $row['heure_envoi'];
            $dernier_timestamp = strtotime($dernier_datetime);
            $maintenant_timestamp = strtotime($datetime_now);

            if (($maintenant_timestamp - $dernier_timestamp) < 3600) {
                // Moins d'une heure : on n'ajoute pas
                $ajouter_donnee = false;
            }
        }

        if ($ajouter_donnee) {
            $sql = "INSERT INTO organisation (temperature, humidite, date_envoi, heure_envoi)
                    VALUES ('$temperature', '$humidity', '$date', '$heure')";
            if ($conn->query($sql) === TRUE) {
                echo "OK";
            } else {
                echo "Erreur SQL: " . $conn->error;
            }
        } else {
            echo "Moins d'une heure depuis la dernière donnée, non enregistré";
        }

    } else {
        echo "Données manquantes ou invalides";
    }
} else {
    echo "Paramètres manquants";
}

$conn->close();
?>
