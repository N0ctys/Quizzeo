<?php
require_once 'db.php';

$message = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $roles = $_POST['roles'] ?? 'utilisateur';

    $rolesAutorises = ['ecole', 'entreprise', 'utilisateur'];

    if ($pseudo === '' || $email === '' || $password === '') {
        $erreur = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Adresse e-mail invalide.';
    } elseif (!in_array($roles, $rolesAutorises, true)) {
        $erreur = 'Rôle invalide.';
    } else {
        try {
            $checkStmt = $pdo->prepare('SELECT id FROM utilisateur WHERE mail = :mail LIMIT 1');
            $checkStmt->execute(['mail' => $email]);

            if ($checkStmt->fetch()) {
                $erreur = 'Cette adresse e-mail est déjà utilisée.';
            } else {
                $id = uniqid('usr_', true);
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $actif = 1;

                $stmt = $pdo->prepare(
                    'INSERT INTO utilisateur (id, mail, Nom, Prenom, mdp, derniere_connexion, Role, actif)
                     VALUES (:id, :mail, :nom, :prenom, :mdp, :derniere_connexion, :role, :actif)'
                );
                $stmt->execute([
                    'id' => $id,
                    'mail' => $email,
                    'nom' => null,
                    'prenom' => $pseudo,
                    'mdp' => $passwordHash,
                    'derniere_connexion' => null,
                    'role' => $roles,
                    'actif' => $actif,
                ]);

                $message = 'Inscription prise en compte pour ' . htmlspecialchars($pseudo, ENT_QUOTES, 'UTF-8') . ' (' . htmlspecialchars($roles, ENT_QUOTES, 'UTF-8') . ').';
            }
        } catch (PDOException $e) {
            $erreur = "Erreur lors de l'enregistrement en base de données.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription QUIZZEO</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="main-inscription">
        <div class="tire-inscrption">
            <h1>S'inscrire</h1>
            <p>Remplissez le formulaire d'inscription afin de pouvoir faire le quiz</p>
        </div>

        <?php if ($erreur !== ''): ?>
            <p class="erreur"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if ($message !== ''): ?>
            <p class="succes"><?= $message ?></p>
        <?php endif; ?>

        <section>
            <form action="main.php" method="POST" class="adhesion">
                <label for="pseudo">Votre pseudo</label>
                <input
                    type="text"
                    id="pseudo"
                    name="pseudo"
                    required
                    placeholder="Alexandrelebg59"
                />

                <label for="email">Votre E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    placeholder="nom@exemple.fr"
                />

                <label for="password">Votre mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="********"
                />

                <label for="roles">Votre rôle</label>
                <select name="roles" id="roles">
                    <option value="ecole">École</option>
                    <option value="entreprise">Entreprise</option>
                    <option value="utilisateur">Utilisateur</option>
                </select>

                <button type="submit">Enregistrer</button>
            </form>

            <p class="lien-inscription">
                Déjà un compte ? <a href="connexion.php">Se connecter</a>
            </p>
        </section>
    </main>
    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
