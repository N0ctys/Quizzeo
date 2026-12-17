<?php

function exiger_role(array $roles): void
{
    $accueils = [
        'admin' => 'index-admin.php',
        'administrateur' => 'index-admin.php',
        'ecole' => 'index-ecole.php',
        'entreprise' => 'index-entreprise.php',
        'utilisateur' => 'index-user.php',
    ];

    $role = $_SESSION['role'] ?? '';

    if (empty($_SESSION['user_id']) || !isset($accueils[$role])) {
        $_SESSION['flash_erreur'] = 'Vous devez être connecté pour accéder à cette page.';
        header('Location: ../backend/connexion.php');
        exit;
    }

    if (!in_array($role, $roles, true)) {
        header('Location: ../frontend/' . $accueils[$role]);
        exit;
    }
}
