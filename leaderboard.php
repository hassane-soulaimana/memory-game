<?php
require_once 'config.php';
session_start();

// Récupérer les scores depuis la BDD
$board = [];
try {
    $db = getDB();
    $stmt = $db->query('SELECT player_name as name, score, pairs, created_at FROM scores ORDER BY score ASC, created_at ASC LIMIT 10');
    $board = $stmt->fetchAll();
} catch (PDOException $e) {
    $board = $_SESSION['board'] ?? [];
    usort($board, function ($a, $b) {
        return $a['score'] - $b['score'];
    });
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classement - Memory</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>🏆 Classement</h1>
            <nav>
                <a href="index.php">Jouer</a>
                <a href="leaderboard.php">Classement</a>
                <a href="profile.php">Profil</a>
            </nav>
        </header>

        <div class="board">
            <h2>Top 10</h2>

            <?php if (empty($board)): ?>
                <p>Aucun score enregistré. Soyez le premier !</p>
            <?php else: ?>
                <?php foreach ($board as $i => $row): ?>
                    <div style="background: #FFF5F7; padding: 15px; margin: 10px 0; border-radius: 10px;">
                        <strong>#<?= $i + 1 ?> - <?= htmlspecialchars($row['name']) ?></strong><br>
                        Score : <?= $row['score'] ?> coups | Paires : <?= $row['pairs'] ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <div style="margin-top: 20px;">
                <a href="index.php"><button>Jouer</button></a>
                <a href="profile.php"><button>Profil</button></a>
            </div>
        </div>
    </div>
</body>

</html>