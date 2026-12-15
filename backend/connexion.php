<?php
session_start();
require_once 'db.php';

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $mdp = $_POST["mdp"] ?? "";

    if ($email === "" || $mdp === "") {
        $erreur = "Merci de remplir tous les champs.";
    } else {
        try {
            $stmt = $pdo->prepare(
                'SELECT id, mail, Nom, Prenom, mdp, Role, actif
                 FROM utilisateur
                 WHERE mail = :mail
                 LIMIT 1'
            );
            $stmt->execute(['mail' => $email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($mdp, $user["mdp"])) {
                $erreur = "E-mail ou mot de passe incorrect.";
            } elseif ((string) $user["actif"] === "0") {
                $erreur = "Votre compte est désactivé.";
            } else {
                $updateStmt = $pdo->prepare(
                    'UPDATE utilisateur SET derniere_connexion = :date_co WHERE id = :id'
                );
                $updateStmt->execute([
                    'date_co' => date('Y-m-d H:i:s'),
                    'id' => $user['id'],
                ]);

                session_regenerate_id(true);
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["prenom"] = $user["Prenom"];
                $_SESSION["nom"] = $user["Nom"];
                $_SESSION["role"] = $user["Role"];

                if (strtolower((string) $user["Role"]) === "administrateur") {
                    header("Location: index-admin.php");
                } else {
                    header("Location: index-admin.php");
                }
                exit;
            }
        } catch (PDOException $e) {
            $erreur = "Erreur lors de la connexion à la base de données.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion QUIZZEO</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="main-connexion">
        <div class="titre-connexion">
            <h1>Se connecter</h1>
            <p>Connectez-vous pour accéder à vos quiz sur QUIZZEO</p>
        </div>

        <?php if ($erreur !== ""): ?>
            <p class="erreur"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <section>
            <form action="connexion.php" method="post" class="Connexion">
                <label for="email">Votre E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    placeholder="nom@exemple.fr"
                />

                <label for="mdp">Votre mot de passe</label>
                <input
                    type="password"
                    id="mdp"
                    name="mdp"
                    required
                    placeholder="Votre mot de passe"
                />

                <button type="submit">Se connecter</button>
            </form>

            <p class="lien-inscription">
                Pas de compte ? <a href="main.php">S'inscrire</a>
            </p>
        </section>
    </main>
    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>