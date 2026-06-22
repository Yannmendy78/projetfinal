<?php
session_start();
if (empty($_SESSION['s_id'])) { header('Location: connexion.php'); exit; }
$role = $_SESSION['s_role'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wakdo caisse - tableau</title>
    <link rel="stylesheet" href="../asset/style-interne.css">
</head>
<body>
    <header class="topo">
        <h1>Wakdo - tableau de bord</h1>
        <nav>
            <span><?= htmlspecialchars($_SESSION['s_matricule']) ?> (<?= htmlspecialchars($role) ?>)</span>
            <a href="deconnexion.php">Sortir</a>
        </nav>
    </header>
    <main class="zone">
        <h2>Que veux-tu faire ?</h2>
        <ul class="actions">
            <?php if ($role === 'admin' || $role === 'cuisine'): ?>
                <li><a href="cuisine.php">Ecran cuisine</a></li>
            <?php endif; ?>
            <?php if ($role === 'admin' || $role === 'comptoir'): ?>
                <li><a href="comptoir.php">Ecran comptoir</a></li>
            <?php endif; ?>
        </ul>
    </main>
</body>
</html>
