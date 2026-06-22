<?php
// appel/demande.php - recoit une demande envoyee par la borne (POST JSON)
// transaction : si une ligne plante on annule tout (sinon on aurait une
// demande vide en base, c'est moche)
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../modele/Demande.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['erreur' => 'POST attendu']);
    exit;
}

$json = json_decode(file_get_contents('php://input'), true);

if (!is_array($json) || empty($json['appel']) || empty($json['lignes'])) {
    http_response_code(400);
    echo json_encode(['erreur' => 'donnees invalides']);
    exit;
}

$pdo = Liaison::pdo();
$pdo->beginTransaction();

try {
    $d = new Demande();
    $d->appel      = (int) $json['appel'];
    $d->style      = ($json['style'] ?? 'sur_place') === 'emporter' ? 'emporter' : 'sur_place';
    $d->montant_du = (float) ($json['montant_du'] ?? 0);
    $d->progres    = 'creation';
    $id = $d->valider();

    foreach ($json['lignes'] as $l) {
        Demande::ajouterLigne(
            $id,
            (string) ($l['designation'] ?? 'item'),
            (float)  ($l['montant'] ?? 0),
            (int)    ($l['quantite'] ?? 1)
        );
    }

    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['erreur' => 'enregistrement impossible']);
    exit;
}

// petite estimation d'attente pour le ticket
$attente = random_int(4, 12);

echo json_encode(['ok' => true, 'demande_id' => $id, 'attente' => $attente]);
