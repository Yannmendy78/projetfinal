<?php
session_start();
require_once __DIR__ . '/../modele/Demande.php';

if (empty($_SESSION['s_id']) || !in_array($_SESSION['s_role'] ?? '', ['admin','comptoir'], true)) {
    header('Location: connexion.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $row = Demande::viaId((int) $_POST['id']);
    if ($row !== null && $row['progres'] === 'au_bar') {
        $d = new Demande();
        $d->id = (int) $row['id'];
        $d->avancer('distribuee');
    }
    header('Location: comptoir.php'); exit;
}

$list = Demande::pourComptoir();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wakdo - comptoir</title>
    <link rel="stylesheet" href="../asset/style-interne.css">
</head>
<body>
    <header class="topo">
        <h1>Comptoir - distribution</h1>
        <nav><a href="bord.php">retour</a></nav>
    </header>
    <main class="zone">
        <p><?= count($list) ?> demande<?= count($list) > 1 ? 's' : '' ?> prete<?= count($list) > 1 ? 's' : '' ?></p>
        <ul class="bdd">
            <?php foreach ($list as $d): ?>
                <li>
                    <strong>N° appel <?= htmlspecialchars($d['appel']) ?></strong>
                    - <?= $d['style'] === 'sur_place' ? 'sur place' : 'a emporter' ?>
                    - <?= number_format($d['montant_du'], 2) ?> €
                    <form method="post" style="display:inline">
                        <input type="hidden" name="id" value="<?= $d['id'] ?>">
                        <button>Distribuer</button>
                    </form>
                </li>
            <?php endforeach; ?>
            <?php if (count($list) === 0): ?>
                <li>rien a distribuer pour le moment</li>
            <?php endif; ?>
        </ul>
    </main>
</body>
</html>
