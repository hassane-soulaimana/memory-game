<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = time();
}

if (isset($_POST['update'])) {
    $newName = trim($_POST['new_name'] ?? '');
    if (!empty($newName)) {
        $_SESSION['user_name'] = $newName;
        header('Location: profile.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Memory</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1> Mon profil</h1>
            <nav>
                <a href="index.php">Jouer</a>
                <a href="leaderboard.php">Classement</a>
                <a href="profile.php">Profil</a>
            </nav>
        </header>

        <div class="profile">
            <h2><?= htmlspecialchars($_SESSION['user_name'] ?? 'Player') ?></h2>

            <form method="POST" style="margin: 20px 0;">
                <div>
                    <label>Modifier le nom :</label>
                    <input type="text" name="new_name" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>" required>
                    <button type="submit" name="update">Enregistrer</button>
                </div>
            </form>

            <div style="background: #FFF5F7; padding: 15px; border-radius: 10px; margin: 20px 0;">
                <h3>Statistiques</h3>
                <p>ID : <strong><?= $_SESSION['user_id'] ?></strong></p>
            </div>

            <a href="index.php"><button>Jouer</button></a>
            <a href="leaderboard.php"><button>Classement</button></a>
        </div>
    </div>
</body>

</html>