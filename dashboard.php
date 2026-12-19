<?php
include 'menu.php';
require_once('connexion11.php');

// Requête pour récupérer le prochain match avec les noms des équipes
$queryMatch = "
    SELECT 
        GROUP_CONCAT(e.nomEquipe ORDER BY e.idEquipe SEPARATOR ' 🆚 ') AS equipes,
        m.dateMatch,
        m.heureMatch
    FROM matchs m
    JOIN equipe e ON m.idMatch = e.idMatch
    WHERE CONCAT(m.dateMatch, ' ', m.heureMatch) >= NOW()
    GROUP BY m.idMatch
    ORDER BY m.dateMatch ASC, m.heureMatch ASC
    LIMIT 1
";
$resultMatch = $mysqli->query($queryMatch);
$match = $resultMatch ? $resultMatch->fetch_assoc() : null;

// Requête pour les données environnementales
$queryEnv = "SELECT temperature, humidite FROM organisation ORDER BY date_enregistrement DESC LIMIT 1";
$resultEnv = $mysqli->query($queryEnv);
$environnement = $resultEnv ? $resultEnv->fetch_assoc() : null;

// Requête pour le dernier score
$queryScore = "
    SELECT 
        e1.nomEquipe AS nomEquipe1,
        e2.nomEquipe AS nomEquipe2,
        m.score1 AS score_equipe1,
        m.score2 AS score_equipe2,
        m.nomMatch,
        m.dateMatch,
        m.heureMatch,
        t.nom AS nom_tournoi
    FROM matchs m
    JOIN equipe e1 ON m.idEquipe1 = e1.idEquipe
    JOIN equipe e2 ON m.idEquipe2 = e2.idEquipe
    LEFT JOIN tournoi t ON m.idTournoi = t.idTournoi
    ORDER BY m.dateMatch DESC, m.heureMatch DESC
    LIMIT 1
";

$resultScore = $mysqli->query($queryScore);
$dernierScore = $resultScore ? $resultScore->fetch_assoc() : null;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil - Stade Virtuel</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron&family=Poppins&display=swap" rel="stylesheet">
  <style>
    /* CSS inchangé pour style visuel */
    body {
      background-image: url("images/terrain.jpg");
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center center;
      background-attachment: fixed;
      height: 100vh;
      font-family: 'Poppins', sans-serif;
      color: white;
    }
    .projecteurs {
      position: absolute;
      width: 100%;
      height: 100%;
      overflow: hidden;
      pointer-events: none;
      z-index: 0;
    }
    .projecteur {
      position: absolute;
      width: 300px;
      height: 800px;
      background: radial-gradient(ellipse at top, rgba(255,255,255,0.3), transparent 80%);
      transform: rotate(45deg);
      animation: lightMove 6s ease-in-out infinite;
    }
    .projecteur.left {
      top: -300px;
      left: -150px;
      transform: rotate(25deg);
    }
    .projecteur.right {
      top: -300px;
      right: -150px;
      transform: rotate(-25deg);
    }
    @keyframes lightMove {
      0% { opacity: 0.2; }
      50% { opacity: 0.4; }
      100% { opacity: 0.2; }
    }
    .contenu {
      position: relative;
      z-index: 2;
      padding-top: 100px;
      text-align: center;
    }
    header h1 {
      font-family: 'Orbitron', sans-serif;
      font-size: 4em;
      text-transform: uppercase;
      letter-spacing: 5px;
      animation: flicker 2s ease-in-out infinite alternate;
      color: rgb(2, 17, 60);
      text-shadow: 0 0 10px rgb(11, 113, 150), 0 0 20px rgb(48, 72, 255);
    }
    @keyframes flicker {
      0% { opacity: 1; }
      50% { opacity: 0.7; }
      100% { opacity: 1; }
    }
    .slogan {
      font-size: 1.8em;
      margin-top: 20px;
      opacity: 0.9;
    }
    .infos {
      display: flex;
      justify-content: space-around;
      background: rgba(0, 0, 0, 0.6);
      padding: 30px 10px;
      font-family: 'Orbitron', sans-serif;
      margin: 40px auto;
      max-width: 1000px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0,255,255,0.3);
      margin-top: 300px
    }
    .bloc-info {
      text-align: center;
    }
    .bloc-info h2 {
      font-size: 2em;
      color: rgb(24, 179, 230);
      margin-bottom: 10px;
    }
    .bloc-info p {
      font-size: 1.2em;
      margin: 5px 0;
    }
  </style>
</head>
<body>

<div class="projecteurs">
  <div class="projecteur left"></div>
  <div class="projecteur right"></div>
</div>

<div class="contenu">
  <header>
    <h1>Bienvenue au Stip Tournoi</h1>
    <div class="slogan">Là où chaque match devient une légende ⚽</div>
  </header>

  <section class="infos">
    <div class="bloc-info">
      <h2>Prochain Match</h2>
      <?php if ($match): ?>
        <p><?= $match['equipes'] ?></p>
        <p><?= date('H:i - d M Y', strtotime($match['dateMatch'] . ' ' . $match['heureMatch'])) ?></p>
      <?php else: ?>
        <p>Aucun match programmé</p>
      <?php endif; ?>
    </div>
    <div class="bloc-info">
      <h2>Température</h2>
      <?php if ($environnement): ?>
        <p><?= $environnement['temperature'] ?>°C</p>
        <p>Humidité : <?= $environnement['humidite'] ?>%</p>
      <?php else: ?>
        <p>Données indisponibles</p>
      <?php endif; ?>
    </div>
    <div class="bloc-info">
      <h2>Dernier Score</h2>
      <?php if ($dernierScore): ?>
        <p><?= $dernierScore['nomEquipe1'] ?> <?= $dernierScore['score_equipe1'] ?> - <?= $dernierScore['score_equipe2'] ?> <?= $dernierScore['nomEquipe2'] ?></p>
        <p><?= $dernierScore['nom_tournoi'] ?></p>
      <?php else: ?>
        <p>Aucun score disponible</p>
      <?php endif; ?>
    </div>
  </section>
</div>

</body>
</html>
