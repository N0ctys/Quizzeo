<?php
session_start();
require_once __DIR__ . '/db.php';

if (empty($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit;
}

$changements = [
    'lancer' => ['brouillon', 'publie'],
    'terminer' => ['publie', 'termine'],
];

$action = $_POST['action'] ?? '';
$id_quizz = $_POST['id_quizz'] ?? '';
$csrf = $_POST['csrf'] ?? '';

if (
    is_string($action) && isset($changements[$action])
    && is_string($id_quizz)
    && is_string($csrf) && hash_equals($_SESSION['csrf'] ?? '', $csrf) && $csrf !== ''
) {
    [$avant, $apres] = $changements[$action];

    $requete = $pdo->prepare(
        'UPDATE questionnaire SET statut = ? WHERE id = ? AND id_1 = ? AND statut = ?'
    );
    $requete->execute([$apres, $id_quizz, $_SESSION['user_id'], $avant]);
}

$page = ($_SESSION['role'] ?? '') === 'entreprise' ? 'index-entreprise.php' : 'index-ecole.php';
header('Location: ../frontend/' . $page);
exit;
