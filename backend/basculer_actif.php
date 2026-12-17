<?php
session_start();
require_once __DIR__ . '/db.php';

// Seul un admin peut faire ça
if (!in_array($_SESSION['role'] ?? '', ['admin', 'administrateur'], true)) {
    http_response_code(403);
    echo 'Accès refusé : session administrateur introuvable. Reconnectez-vous.';
    exit;
}

// Liste blanche : on ne met jamais un nom de table venant du client directement dans la requête
$tables = ['utilisateur' => 'utilisateur', 'questionnaire' => 'questionnaire'];
$type = $_POST['type'] ?? '';
$id = trim($_POST['id'] ?? '');
$actif = ($_POST['actif'] ?? '') === '1' ? 1 : 0;

if (!isset($tables[$type]) || $id === '') {
    http_response_code(400);
    echo 'Requête invalide (type ou id manquant).';
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE {$tables[$type]} SET actif = ? WHERE id = ?");
    $stmt->execute([$actif, $id]);
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Erreur base de données (la colonne actif existe-t-elle ?).';
    exit;
}

http_response_code(204);
