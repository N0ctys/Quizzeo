<?php
session_start();
require_once __DIR__ . '/db.php';


if (!in_array($_SESSION['role'] ?? '', ['admin', 'administrateur'], true)) {
    http_response_code(403);
    exit;
}


$tables = ['utilisateur' => 'utilisateur', 'questionnaire' => 'questionnaire'];
$type = $_POST['type'] ?? '';
$id = trim($_POST['id'] ?? '');
$actif = ($_POST['actif'] ?? '') === '1' ? 1 : 0;

if (!isset($tables[$type]) || $id === '') {
    http_response_code(400);
    exit;
}

$stmt = $pdo->prepare("UPDATE {$tables[$type]} SET actif = ? WHERE id = ?");
$stmt->execute([$actif, $id]);

http_response_code(204);
