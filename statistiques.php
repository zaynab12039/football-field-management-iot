<?php
include 'connexion11.php';
include 'menu.php';

$sql = "
SELECT 
    m.idMatch, m.nomMatch, m.dateMatch, m.heureMatch,
    m.score1, m.score2, m.idTournoi,
    e1.nomEquipe AS equipe1,
    e2.nomEquipe AS equipe2,
    t.nom AS nom
FROM matchs m
JOIN equipe e1 ON m.idEquipe1 = e1.idEquipe
JOIN equipe e2 ON m.idEquipe2 = e2.idEquipe
LEFT JOIN tournoi t ON m.idTournoi = t.idTournoi
ORDER BY m.dateMatch DESC
";


$result = $mysqli->query($sql);

if (!$result) {
    die("Erreur SQL : " . $mysqli->error);
}

$totalMatches = $result->num_rows;
$totalScore = 0;
$maxScore = 0;
$equipeStats = [];

while ($row = $result->fetch_assoc()) {
    $totalScore += $row['score1'] + $row['score2'];
    $maxScore = max($maxScore, $row['score1'], $row['score2']);
    $matchs[] = $row;

    // Statistiques par équipe
    $e1 = $row['equipe1'];
    $e2 = $row['equipe2'];

    $equipeStats[$e1]['buts'] = ($equipeStats[$e1]['buts'] ?? 0) + $row['score1'];
    $equipeStats[$e1]['matchs'] = ($equipeStats[$e1]['matchs'] ?? 0) + 1;

    $equipeStats[$e2]['buts'] = ($equipeStats[$e2]['buts'] ?? 0) + $row['score2'];
    $equipeStats[$e2]['matchs'] = ($equipeStats[$e2]['matchs'] ?? 0) + 1;
}

$averageScore = $totalMatches > 0 ? round($totalScore / ($totalMatches * 2), 2) : 0;

$labelsEquipes = json_encode(array_keys($equipeStats));
$butsEquipes = json_encode(array_map(fn($e) => round($e['buts'] / $e['matchs'], 2), $equipeStats));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques des matchs</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
    <style>
        body {
            background-image: url("images/terrain.jpg");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
            background-attachment: fixed;
            color: white;
        }
        .container {
            background-color: rgba(0, 0, 0, 0.75);
            padding: 30px;
            border-radius: 15px;
            margin-top: 50px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #ffc107;
        }
        table {
            color: white;
            background-color:rgba(52, 58, 64, 0.15);
        }
        th {
            background-color: #343a40;
            color: white;
            text-align: center;
        }
        td {
            color:white;
            text-align: center;
        }
        .winner {
            background-color:rgba(212, 237, 218, 0.16);
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Statistiques des matchs</h2>

    <div class="mb-4">
        <strong>Total des matchs :</strong> <?= $totalMatches ?>
    </div>

    <div class="form-group">
        <input type="text" id="searchInput" class="form-control" placeholder="Rechercher un match ou une équipe...">
    </div>

    <?php if (empty($matchs)): ?>
        <div class="alert alert-warning text-center">Aucun match trouvé dans la base de données.</div>
    <?php else: ?>
        <table class="table table-bordered table-hover" id="matchTable">
            <thead>
                <tr>
                    <th>Tournoi</th>
                    <th>Nom du match</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Équipe 1</th>
                    <th>Équipe 2</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($matchs as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nom'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($row['nomMatch']) ?></td>
                        <td><?= htmlspecialchars($row['dateMatch']) ?></td>
                        <td><?= htmlspecialchars($row['heureMatch']) ?></td>
                        <td>
                            <a href="detail_match.php?idMatch=<?= $row['idMatch'] ?>&equipe=1">
                                <?= htmlspecialchars($row['equipe1']) ?>
                            </a>
                        </td>
                        <td>
                            <a href="detail_match.php?idMatch=<?= $row['idMatch'] ?>&equipe=2">
                                <?= htmlspecialchars($row['equipe2']) ?>
                            </a>
                        </td>
                        <td>
                            <span class="<?= $row['score1'] > $row['score2'] ? 'winner' : '' ?>"><?= $row['score1'] ?></span> - 
                            <span class="<?= $row['score2'] > $row['score1'] ? 'winner' : '' ?>"><?= $row['score2'] ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <button class="btn btn-warning" onclick="exportTableToExcel()">Exporter en Excel</button>

    <canvas id="scoreChart" height="100"></canvas>
    <canvas id="averageChart" height="80"></canvas>
</div>

<script>
// Filtrage de la table
const searchInput = document.getElementById('searchInput');
searchInput.addEventListener('keyup', function () {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll("#matchTable tbody tr");
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

// Export Excel
function exportTableToExcel() {
    const table = document.getElementById("matchTable");
    const wb = XLSX.utils.table_to_book(table, {sheet: "Matchs"});
    XLSX.writeFile(wb, "matchs.xlsx");
}

// Graphique score par match
const ctx = document.getElementById('scoreChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($matchs, 'nomMatch')) ?>,
        datasets: [
            {
                label: 'Équipe 1',
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                data: <?= json_encode(array_column($matchs, 'score1')) ?>
            },
            {
                label: 'Équipe 2',
                backgroundColor: 'rgba(255, 99, 132, 0.6)',
                data: <?= json_encode(array_column($matchs, 'score2')) ?>
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Graphique moyenne des buts par équipe
const avgCtx = document.getElementById('averageChart').getContext('2d');
new Chart(avgCtx, {
    type: 'line',
    data: {
        labels: <?= $labelsEquipes ?>,
        datasets: [{
            label: 'Moyenne de buts par match',
            data: <?= $butsEquipes ?>,
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 2,
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</body>
</html>
