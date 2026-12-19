<?php
include 'menu.php';
require_once('connexion11.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>HeatMap Joueur – Terrain Foot</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e0f7fa, #ffffff);
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-image: url("images/terrain.jpg");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
            background-attachment: fixed;
            color: white;
        }

        header {
            padding: 1.5rem 1rem;
            background-color:rgba(0, 0, 0, 0.66);
            color: #fff;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
        }

        header h2 {
            font-weight: 600;
            font-size: 1.8rem;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
        }

        header h2 svg {
            width: 28px;
            height: 28px;
            fill: #ffeb3b;
            filter: drop-shadow(0 0 1px #00000055);
        }

        main {
            flex-grow: 1;
            padding: 1rem;
            max-width: 1200px;
            margin: 0 auto 2rem auto;
            width: 100%;
            display: flex;
            gap: 1rem;
        }

        #map {
            flex: 1;
            height: 600px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            background: url("images/stade.jpg") no-repeat center center;
            background-size: cover;
            position: relative;
        }

        /* Barre verticale des vitesses */
        #speed-bar {
            position: fixed; /* Fixe à droite même au scroll */
            top: 50%;
            right: 0;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
            padding: 1rem;
            width: 180px;
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
            font-family: 'Poppins', sans-serif;
            box-shadow: -2px 0 5px rgba(0, 0, 0, 0.5);
            z-index: 1000;
            user-select: none;
        }

        #speed-bar h3 {
            margin-bottom: 1rem;
            font-weight: 600;
            font-size: 1.2rem;
            text-align: center;
        }

        #speed-bar p {
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        footer {
            text-align: center;
            padding: 0.75rem;
            background:rgba(0, 0, 0, 0.67);
            color: #eee;
            font-size: 0.9rem;
            user-select: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            header h2 {
                font-size: 1.4rem;
            }
            #map {
                height: 400px;
            }
            #speed-bar {
                width: 140px;
                padding: 0.5rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <h2>
            <!-- Icône simple balle de foot en SVG -->
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" stroke="#444" stroke-width="2" fill="#ffeb3b"/>
                <path d="M12 2 L15 9 L22 9 L17 14 L19 21 L12 17 L5 21 L7 14 L2 9 L9 9 Z" fill="#00796b" />
            </svg>
            Carte de chaleur des Déplacements du Joueur
        </h2>
    </header>

    <main>
        <div id="map"></div>

        <!-- Barre de vitesses -->
        <div id="speed-bar">
            <p> <span id="date-now">--</span></p>
            <p> <span id="time-now">--</span></p>
            <h3>Vitesse Joueur</h3>
            <p>Vitesse actuelle : <span id="current-speed">0</span> km/h</p>
            <p>Vitesse min : <span id="min-speed">0</span> km/h</p>
            <p>Vitesse max : <span id="max-speed">0</span> km/h</p>
            <div style="margin-top: 20px; text-align: center;">
    <button onclick="resetData()" style="
        background-color: #ff4444;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
        box-shadow: 0 2px 4px rgba(0,0,0,0.3);
    ">
         Remise à zéro des données
    </button>
</div>
    </main>

    <footer>
        &copy; 2025 Stip Tournoi 
    </footer>

    <!-- Leaflet + Heatmap plugin -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.heat/dist/leaflet-heat.js"></script>
<script>
    var map = L.map('map', {
    crs: L.CRS.Simple,
    minZoom: -1,
    maxZoom: 1,
    zoomControl: true
});

var bounds = [[0,0], [600,1000]];
L.imageOverlay('terrain.png', bounds).addTo(map);
map.fitBounds(bounds);

let heat;  // Pour stocker la heatmap
let heatPoints = [];
let minSpeed = Infinity;
let maxSpeed = 0;

// Fonction pour charger et afficher les données GPS
function loadData() {
    fetch('gps_data_xy.php')
        .then(response => response.json())
        .then(data => {
            heatPoints = data.map(d => [d.y, d.x, 1]); // x et y inversés car Leaflet attend [lat, lng]

            // Mettre à jour min, max vitesse
            minSpeed = Infinity;
            maxSpeed = 0;
            data.forEach(point => {
                if(point.speed !== undefined && point.speed !== null){
                    if(point.speed < minSpeed) minSpeed = point.speed;
                    if(point.speed > maxSpeed) maxSpeed = point.speed;
                }
            });

            let currentSpeed = data.length && data[data.length - 1].speed !== undefined ? data[data.length - 1].speed : 0;

            // Affichage vitesse dans la barre
            document.getElementById('current-speed').textContent = currentSpeed.toFixed(2);
            document.getElementById('min-speed').textContent = (minSpeed === Infinity ? 0 : minSpeed).toFixed(2);
            document.getElementById('max-speed').textContent = maxSpeed.toFixed(2);

            if (heat) {
                heat.setLatLngs(heatPoints);
            } else {
                heat = L.heatLayer(heatPoints, {
                    radius: 25,
                    blur: 15,
                    maxZoom: 1,
                    gradient: {
                        0.2: 'blue',
                        0.4: 'lime',
                        0.6: 'yellow',
                        0.8: 'orange',
                        1.0: 'red'
                    }
                }).addTo(map);
            }
        })
        .catch(err => {
            console.error("Erreur lors du chargement des données GPS :", err);
            alert("Impossible de charger les données GPS.");
        });
}



// Chargement initial
loadData();

// Rafraîchir toutes les 10 secondes (10000 ms)
setInterval(loadData, 10000);

// Affichage dynamique de la date et de l'heure en temps réel
setInterval(() => {
    const now = new Date();
    const date = now.toISOString().split("T")[0]; // YYYY-MM-DD
    const time = now.toTimeString().split(" ")[0]; // HH:MM:SS

    document.getElementById("date-now").textContent = "Date : " + date;
    document.getElementById("time-now").textContent = "Heure : " + time;
}, 1000);

function resetData() {
    if (confirm("Êtes-vous sûr de vouloir supprimer toutes les données GPS ?")) {
        fetch('reset_gps.php')
            .then(response => response.text())
            .then(result => {
                alert("Données réinitialisées !");
                loadData(); // recharge la carte
            })
            .catch(err => {
                console.error("Erreur lors de la réinitialisation :", err);
                alert(" Erreur pendant la réinitialisation.");
            });
    }
}


</script>
</body>
</html>
