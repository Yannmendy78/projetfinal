<?php
// appel/carte.php - renvoie la carte au format JSON (consomme par la borne)
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../modele/Repas.php';

$famille = $_GET['famille'] ?? null;
$data = $famille ? Repas::parFamille($famille) : Repas::obtenir();

echo json_encode($data, JSON_UNESCAPED_UNICODE);
