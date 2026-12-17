<?php
session_start();
require_once __DIR__ . '/db.php';

$erreur = $_SESSION["flash_erreur"] ?? "";
$succes = $_SESSION["flash_succes"] ?? "";
unset($_SESSION["flash_erreur"], $_SESSION["flash_succes"]);

$pages = [
    "admin"          => "../frontend/index-admin.php",
    "administrateur" => "../frontend/index-admin.php",
    "ecole"          => "../frontend/index-ecole.php",
    "entreprise"     => "../frontend/index-entreprise.php",
    "utilisateur"    => "../frontend/index-user.php",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $mdp   = $_POST["mdp"] ?? "";

    if ($email === "" || $mdp === "") {
        $erreur = "Merci de remplir tous les champs.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, Prenom, mdp, Role, actif FROM utilisateur WHERE mail = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            $role = strtolower(trim($user["Role"] ?? ""));

            if (!$user || !password_verify($mdp, $user["mdp"])) {
                $erreur = "E-mail ou mot de passe incorrect.";
            } elseif ((string) $user["actif"] === "0") {
                $erreur = "Votre compte est désactivé.";
            } elseif (!isset($pages[$role])) {
                $erreur = "Rôle inconnu : contactez un administrateur.";
            } else {
                $stmt = $pdo->prepare("UPDATE utilisateur SET derniere_connexion = ? WHERE id = ?");
                $stmt->execute([date("Y-m-d H:i:s"), $user["id"]]);

                session_regenerate_id(true);
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["prenom"]  = $user["Prenom"];
                $_SESSION["role"]    = $role;

                if (!empty($_SESSION["quizz_token"])) {
                    header("Location: repondre.php?token=" . urlencode($_SESSION["quizz_token"]));
                    exit;
                }

                header("Location: " . $pages[$role]);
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
    <link rel="stylesheet" href="../frontend/style.css">
</head>
<body>
    <main class="main-connexion">
        <div class="titre-connexion">
            <h1>Se connecter</h1>
            <p>Connectez-vous pour accéder à vos quiz sur QUIZZEO</p>
        </div>

        <?php if ($succes !== ""): ?>
            <p class="succes"><?= htmlspecialchars($succes, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if ($erreur !== ""): ?>
            <p class="erreur"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <section>
            <form action="#" method="post" class="Connexion">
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
    <?php include __DIR__ . '/../frontend/footer.php'; ?>
</body>
</html>
