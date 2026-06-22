<?php
session_start();
require_once __DIR__ . '/../modele/Demande.php';

if (empty($_SESSION['s_id']) || !in_array($_SESSION['s_role'] ?? '', ['admin','cuisine'], true)) {
    header('Location: connexion.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['vers'])) {
    $row = Demande::viaId((int) $_POST['id']);
    if ($row !== null && in_array($_POST['vers'], ['en_main','au_bar'], true)) {
        $d = new Demande();
        $d->id = (int) $row['id'];
        $d->avancer($_POST['vers']);
    }
    header('Location: cuisine.php'); exit;
}

$list = Demande::pourCuisine();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wakdo - cuisine</title>
    <link rel="stylesheet" href="../asset/style-interne.css">
</head>
<body>
    <header class="topo">
        <h1>Cuisine</h1>
        <nav><a href="bord.php">retour</a></nav>
    </header>
    <main class="zone">
        <p><?= count($list) ?> demande<?= count($list) > 1 ? 's' : '' ?> en cours</p>
        <table class="grille">
            <thead><tr><th>#</th><th>N° appel</th><th>Progres</th><th>Heure</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($list as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['id']) ?></td>
                    <td><?= htmlspecialchars($d['appel']) ?></td>
                    <td><?= htmlspecialchars($d['progres']) ?></td>
                    <td><?= date('H:i', strtotime($d['debutee_le'])) ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $d['id'] ?>">
                            <?php if ($d['progres'] === 'creation'): ?>
                                <button name="vers" value="en_main">Commencer</button>
                            <?php else: ?>
                                <button name="vers" value="au_bar">Annoncer au bar</button>
                            <?php endif; ?>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (count($list) === 0): ?>
                    <tr><td colspan="5">aucune demande en cours</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
