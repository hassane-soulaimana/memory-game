<?php
// Configuration session pour Plesk
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);

session_start();

require_once 'Game.php';
require_once 'config.php';

// Init la session
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = time();
}

if (!isset($_SESSION['user_name'])) {
    $_SESSION['user_name'] = 'Player_' . $_SESSION['user_id'];
}

// Reset game
if (isset($_POST['reset'])) {
    unset($_SESSION['game']);
    header('Location: index.php');
    exit;
}

// Start
if (isset($_POST['start'])) {
    $pairs = (int)($_POST['pairs'] ?? 6);
    $name = trim($_POST['name'] ?? $_SESSION['user_name']);

    if (empty($name)) {
        $name = 'Player_' . $_SESSION['user_id'];
    }

    $_SESSION['user_name'] = $name;
    $player = new Player($_SESSION['user_id'], $name, 0);
    $game = new Game($pairs);
    $game->start($player);
    $_SESSION['game'] = $game->toArray();
    header('Location: index.php');
    exit;
}

// Click sur une carte
if (isset($_POST['card']) && isset($_SESSION['game'])) {
    $game = Game::fromArray($_SESSION['game']);
    $id = (int)$_POST['card'];
    $game->reveal($id);
    $_SESSION['game'] = $game->toArray();

    // Ne pas rediriger immédiatement, laisser afficher
    $state = $game->state;
} // Hide non-matching cards
if (isset($_POST['hide']) && isset($_SESSION['game'])) {
    $game = Game::fromArray($_SESSION['game']);
    if (count($game->revealed) === 2) {
        if ($game->revealed[0]->name !== $game->revealed[1]->name) {
            $game->hide();
        }
    }
    $_SESSION['game'] = $game->toArray();
    header('Location: index.php');
    exit;
}

// Chargement de la session
$game = null;
$state = 'init';

if (isset($_SESSION['game'])) {
    $game = Game::fromArray($_SESSION['game']);
    $state = $game->state;
}

// Score
if ($state === 'finished' && $game) {
    if ($game->player) {
        // Sauvegarder en session
        if (!isset($_SESSION['board'])) {
            $_SESSION['board'] = [];
        }
        $_SESSION['board'][] = [
            'name' => $game->player->name,
            'score' => $game->moves,
            'pairs' => $game->pairs,
        ];

        try {
            $db = getDB();
            $stmt = $db->prepare('INSERT INTO scores (player_name, score, pairs) VALUES (?, ?, ?)');
            $stmt->execute([
                $game->player->name,
                $game->moves,
                $game->pairs
            ]);
        } catch (PDOException $e) {
        }
    }
    unset($_SESSION['game']);
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memory - Jeu</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1> Memory</h1>
            <nav>
                <a href="index.php">Jouer</a>
                <a href="leaderboard.php">Classement</a>
                <a href="profile.php">Profil</a>
            </nav>
        </header>

        <?php if ($state === 'init'): ?>
            <div class="setup">
                <h2>Nouvelle partie</h2>
                <form method="POST">
                    <div>
                        <label>Nom :</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($_SESSION['user_name']) ?>" required>
                    </div>

                    <div>
                        <label>Paires (3-12) :</label>
                        <input type="number" name="pairs" min="3" max="12" value="6" required>
                    </div>

                    <button type="submit" name="start">Commencer</button>
                </form>
            </div>

        <?php elseif ($state === 'playing' && $game): ?>
            <div class="info">
                <div>Joueur : <strong><?= htmlspecialchars($game->player->name) ?></strong></div>
                <div>Coups : <strong><?= $game->moves ?></strong></div>
                <div>Paires : <strong><?= $game->found ?> / <?= $game->pairs ?></strong></div>
            </div>

            <form method="POST" id="gameForm">
                <div class="game-board">
                    <?php foreach ($game->cards as $card): ?>
                        <button type="submit" name="card" value="<?= $card->id ?>"
                            class="card <?= $card->matched ? 'matched' : '' ?> <?= $card->revealed ? 'revealed' : '' ?>"
                            <?= ($card->matched || $card->revealed) ? 'disabled' : '' ?>>
                            <span class="card-front">?</span>
                            <span class="card-back"><?= $card->emoji ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </form>

            <?php if ($game && count($game->revealed) === 2 && $game->revealed[0]->name !== $game->revealed[1]->name): ?>
                <script>
                    setTimeout(function() {
                        var form = document.createElement('form');
                        form.method = 'POST';
                        form.style.display = 'none';
                        var input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'hide';
                        input.value = '1';
                        form.appendChild(input);
                        document.body.appendChild(form);
                        form.submit();
                    }, 1500);
                </script>
            <?php endif; ?>

            <div style="text-align: center; margin-top: 20px;">
                <form method="POST" style="display: inline;">
                    <button type="submit" name="reset">Nouvelle partie</button>
                </form>
            </div>

        <?php elseif ($state === 'finished' && $game): ?>
            <div class="over">
                <h2>Partie terminée !</h2>
                <p>Bravo <strong><?= htmlspecialchars($game->player->name) ?></strong> !</p>
                <p>Score : <strong><?= $game->moves ?> coups</strong></p>

                <form method="POST" style="display: inline;">
                    <button type="submit" name="reset">Rejouer</button>
                </form>
                <a href="leaderboard.php" style="display: inline;"><button type="button">Classement</button></a>
                <a href="profile.php" style="display: inline;"><button type="button">Profil</button></a>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>