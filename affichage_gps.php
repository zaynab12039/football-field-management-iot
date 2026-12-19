<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des Données GPS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f7fa;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 1000px;
            margin: auto;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #2980b9;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>📍 Historique des Données GPS</h2>

    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "terrain";

    // Connexion à la base de données
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        echo "<p class='error'>❌ Connexion échouée : " . htmlspecialchars($conn->connect_error) . "</p>";
    } else {
        $result = $conn->query("SELECT * FROM gps_data ORDER BY id DESC");

        if ($result && $result->num_rows > 0) {
            echo "<table>";
            echo "<tr>
                    <th>ID</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Vitesse (km/h)</th>
                    <th>Altitude</th>
                    <th>Heure UTC</th>
                    <th>Date</th>
                </tr>";

            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row["id"]) . "</td>
                        <td>" . htmlspecialchars($row["latitude"]) . "</td>
                        <td>" . htmlspecialchars($row["longitude"]) . "</td>
                        <td>" . htmlspecialchars($row["speed"]) . "</td>
                        <td>" . htmlspecialchars($row["altitude"]) . "</td>
                        <td>" . htmlspecialchars($row["timestamp_utc"]) . "</td>
                        <td>" . htmlspecialchars($row["date_utc"]) . "</td>
                    </tr>";
            }

            echo "</table>";
        } else {
            echo "<p class='error'>Aucune donnée GPS disponible.</p>";
        }

        $conn->close();
    }
    ?>

</body>
</html>
