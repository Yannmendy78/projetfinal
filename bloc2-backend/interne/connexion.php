<?php
// connexion staff
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
require_once __DIR__ . '/../modele/Salarie.php';

$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule = trim($_POST['matricule'] ?? '');
    $clair     = $_POST['mdp'] ?? '';
    $s = Salarie::entrer($matricule, $clair);
    if ($s !== null) {
        // regenere l'id pour bloquer la session fixation
        session_regenerate_id(true);
        $_SESSION['s_id']        = $s['id'];
        $_SESSION['s_matricule'] = $s['matricule'];
        $_SESSION['s_role']      = $s['role'];
        header('Location: bord.php'); exit;
    }
    $msg = 'Matricule ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wakdo caisse - acces staff</title>
    <link rel="stylesheet" href="../asset/style-interne.css">
</head>
<body class="page-entree">
    <main class="cadre-entree">
        <p class="marque">Wakdo</p>
        <h1>Acces caisse</h1>
        <?php if ($msg !== null): ?>
            <p class="alerte" role="alert"><?= htmlspecialchars($msg) ?></p>
        <?php endif; ?>
        <form method="post">
            <label>Matricule
                <input type="text" name="matricule" required autofocus autocomplete="username">
            </label>
            <label>Mot de passe
                <input type="password" name="mdp" required autocomplete="current-password">
            </label>
            <button type="submit">Valider</button>
        </form>
        <p class="memo">Demo (mdp <code>wakdo123</code>) :
            <code>admin</code>, <code>cuisine</code>, <code>comptoir</code></p>
    </main>
</body>
</html>
