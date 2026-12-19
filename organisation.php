<?php
include('connexion11.php');
include 'menu.php';

$host = 'localhost'; 
$db   = 'terrain';  
$user = 'root';  
$pass = '';      

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Échec de la connexion à la base de données : " . $conn->connect_error);
}

$date_today = date('Y-m-d');

$sql = "SELECT * FROM organisation ORDER BY date_envoi DESC, heure_envoi DESC LIMIT 6";
$result = $conn->query($sql);

$sql_matchs_today = "SELECT heureMatch FROM matchs WHERE dateMatch = '$date_today' ORDER BY heureMatch ASC";
$res_matchs_today = $conn->query($sql_matchs_today);

$reservations_today = 0;
$heures_matchs = [];

if ($res_matchs_today && $res_matchs_today->num_rows > 0) {
    $reservations_today = $res_matchs_today->num_rows;
    while ($row = $res_matchs_today->fetch_assoc()) {
        $heures_matchs[] = $row['heureMatch'];
    }
}

$seuil_temperature = 35;
$sql_alertes = "SELECT COUNT(*) as total_alertes FROM organisation WHERE temperature > $seuil_temperature AND date_envoi = '$date_today'";
$res_alertes = $conn->query($sql_alertes);
$alertes_actives = ($res_alertes) ? $res_alertes->fetch_assoc()['total_alertes'] : 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Planification - Terrain</title>
    <style>
        /* Reset minimal */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-image: url("images/terrain.jpg");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
            background-attachment: fixed;
            min-height: 100vh;
            color: #333;
            padding: 20px 10px 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }


        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 700;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
        }

        #dashboard {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 30px;
        }

        #dashboard > div {
            background: white;
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            min-width: 220px;
            font-weight: 600;
            font-size: 1.1rem;
            text-align: center;
            color: #34495e;
        }

        #dashboard button#export-btn {
            background-color: #27ae60;
            border: none;
            color: white;
            font-size: 1rem;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(39, 174, 96, 0.5);
            transition: background-color 0.3s ease;
            font-weight: 700;
        }
        #dashboard button#export-btn:hover {
            background-color: #219150;
        }

        table {
            border-collapse: collapse;
            width: 95%;
            max-width: 1000px;
            margin: 0 auto 40px;
            background: rgba(255 255 255 / 0.9);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 14px 18px;
            border-bottom: 1px solid #eee;
            text-align: center;
            font-weight: 600;
        }

        th {
            background: #3498db;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        tbody tr:hover {
            background: #f0f8ff;
        }

        tbody tr:nth-child(even) {
            background-color: #fafafa;
        }

        button#export-btn {
            display: block;
            margin: 20px auto 40px;
            background-color: #2980b9;
            border: none;
            padding: 14px 30px;
            border-radius: 25px;
            color: white;
            font-size: 1.1rem;
            cursor: pointer;
            font-weight: 700;
            box-shadow: 0 6px 12px rgba(41, 128, 185, 0.5);
            transition: background-color 0.3s ease;
        }
        button#export-btn:hover {
            background-color: #1f5a7a;
        }

        #data-container {
            max-width: 600px;
            margin: 0 auto 40px;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.07);
            font-size: 1.1rem;
            text-align: left;
            color: #2c3e50;
        }

        #graph-section {
    display: flex;
    justify-content: flex-start; /* aligne à gauche */
    align-items: flex-start;
    gap: 30px;
    max-width: 1200px;
    
}

/* Pour que le graphique soit plus large */
#graphique {
    border-radius: 15px;
    background: white;
    padding: 25px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    flex: 3 1 750px; /* plus large que 600px */
    max-width: 75%; /* optionnel, pour bien contrôler la largeur */
    
}

/* Conteneur des stats et alertes à côté */
#graph-section > div {
    display: flex;
    flex-direction: column;
    gap: 20px;
    flex: 1 1 350px; /* largeur fixe pour le bloc à droite */
    
}


/* Stats et alertes restent inchangés */
#stats, #alertes {
    background: white;
    border-radius: 15px;
    padding: 20px 30px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    color: #34495e;
    font-weight: 600;
    font-size: 1.1rem;
    min-height: 180px;
}

    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h1>Organisation avec les conditions météorologiques 🌦️</h1>

    <div id="dashboard">
        <div>📅 Réservations aujourd’hui : <?= $reservations_today ?></div>
        <div>Heures des matchs : 
            <?php
                if (!empty($heures_matchs)) {
                    echo implode(', ', $heures_matchs);
                } else {
                    echo '-';
                }
            ?>
        </div>
        <form action="liste_match.php" method="GET" style="margin:0;">
            <button type="submit" id="export-btn">Modifier les réservations</button>
        </form>
    </div>

    <h3 style="text-align:center; margin-bottom: 15px;">Derniers résultats</h3>
    <table>
        <thead>
            <tr>
                <th>Température 🌡️</th>
                <th>Humidité 💧</th>
                <th>Date</th>
                <th>Heure</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['temperature']) ?> °C</td>
                        <td><?= htmlspecialchars($row['humidite']) ?> %</td>
                        <td><?= htmlspecialchars($row['date_envoi']) ?></td>
                        <td><?= htmlspecialchars($row['heure_envoi']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">Aucune donnée disponible</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <button id="export-btn" onclick="getData()">Voir les dernières données</button>
    <div id="data-container"></div>

    <h3 style="text-align:left; margin: 40px 0 20px 40px;">📈 Historique Température & Humidité</h3>
    <div id="graph-section">
        <canvas id="graphique" width="600" height="300"></canvas>
        <div>
            <div id="stats"></div>
            <div id="alertes"></div>
        </div>
    </div>

<script>
function getData() {
    fetch('get_data.php')
        .then(response => response.json())
        .then(data => {
            let htmlContent = `<p>Température : <strong>${data.temperature}°C</strong></p>`;
            htmlContent += `<p>Humidité : <strong>${data.humidite}%</strong></p>`;
            htmlContent += `<p>Heure de l'envoi : <strong>${data.heure_envoi}</strong></p>`;
            document.getElementById('data-container').innerHTML = htmlContent;
        })
        .catch(error => {
            console.error('Erreur:', error);
            document.getElementById('data-container').innerHTML = `<p style="color:red;">Erreur lors de la récupération des données.</p>`;
        });
}

window.onload = function () {
    fetch('get_mesures.php')
        .then(res => res.json())
        .then(data => {
            if (!data.length) {
                document.getElementById('alertes').innerHTML = '<p style="color:#555;">Aucune donnée historique disponible.</p>';
                return;
            }

            const labels = data.map(d => d.datetime).reverse();
            const temp = data.map(d => d.temp).reverse();
            const hum = data.map(d => d.hum).reverse();

            new Chart(document.getElementById('graphique'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Température (°C)',
                            data: temp,
                            borderColor: 'rgba(231, 76, 60, 0.9)',
                            backgroundColor: 'rgba(231, 76, 60, 0.2)',
                            fill: true,
                            tension: 0.3,
                            pointRadius: 3,
                        },
                        {
                            label: 'Humidité (%)',
                            data: hum,
                            borderColor: 'rgba(52, 152, 219, 0.9)',
                            backgroundColor: 'rgba(52, 152, 219, 0.2)',
                            fill: true,
                            tension: 0.3,
                            pointRadius: 3,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    scales: {
                        x: {
                           display: true,
title: {
display: true,
text: 'Date & Heure'
}
},
y: {
display: true,
title: {
display: true,
text: 'Valeurs'
}
}
},
plugins: {
legend: {
position: 'top',
labels: {
font: {
size: 14
}
}
},
tooltip: {
enabled: true
}
}
}
});
        // Stats affichées
        const statsDiv = document.getElementById('stats');
        const temperatures = temp.map(Number);
        const humidites = hum.map(Number);
        statsDiv.innerHTML = `
            <p><strong>Température Max : </strong>${Math.max(...temperatures)} °C</p>
            <p><strong>Température Min : </strong>${Math.min(...temperatures)} °C</p>
            <p><strong>Humidité Max : </strong>${Math.max(...humidites)} %</p>
            <p><strong>Humidité Min : </strong>${Math.min(...humidites)} %</p>
        `;

        // Alertes
        const alertesDiv = document.getElementById('alertes');
        const seuil = <?= $seuil_temperature ?>;
        const alertesCount = <?= $alertes_actives ?>;
        if (alertesCount > 0) {
            alertesDiv.innerHTML = `<p class="red">⚠️ Alerte : ${alertesCount} dépassement(s) de température > ${seuil} °C aujourd'hui.</p>`;
        } else {
            alertesDiv.innerHTML = `<p class="green">✅ Pas d'alerte de température aujourd'hui.</p>`;
        }
    })
    .catch(err => {
        console.error('Erreur chargement graphique:', err);
        document.getElementById('alertes').innerHTML = '<p style="color:red;">Erreur lors du chargement des données.</p>';
    });
};
</script>

</body> </html> 
