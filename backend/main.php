<?php
$message = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $roles = $_POST['roles'] ?? '';

    if ($prenom === '' || $email === '' || $password === '') {
        $erreur = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Adresse e-mail invalide.';
    } else {
        // Pense à hacher le mot de passe avant stockage :
        // $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $message = 'Inscription prise en compte pour ' . htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') . ' (' . htmlspecialchars($roles, ENT_QUOTES, 'UTF-8') . ').';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription QUIZZEO</title>
    <link rel="stylesheet" href="../frontend/style.css">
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
            <form action="#" method="POST" class="adhesion">
                <label for="prenom">Votre prénom</label>
                <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    required
                    placeholder="Alexandre59"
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
</body>
</html>