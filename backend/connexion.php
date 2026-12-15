<?php
session_start();

$erreur = "";

// Correspondance rôle (valeur en BDD) => page
$pages = [
    "admin"       => "../frontend/index-admin.php",
    "ecole"       => "../frontend/index-ecole.php",
    "utilisateur" => "../frontend/index-utilisateur.php",
    "entreprise"  => "../frontend/index-entreprise.php",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $mdp   = $_POST["mdp"] ?? "";

    if ($email === "" || $mdp === "") {
        $erreur = "Merci de remplir tous les champs.";
    } else {
        // Connexion à la base (adapte host / user / mot de passe)
        $pdo = new PDO(
            "mysql:host=localhost;dbname=bdd_form;charset=utf8mb4",
            "root",
            "",
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $stmt = $pdo->prepare("SELECT id, mdp, Role FROM utilisateur WHERE mail = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($mdp, $user["mdp"])) {
            session_regenerate_id(true);
            $role = strtolower(trim($user["Role"]));

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["role"]    = $role;

            if (isset($pages[$role])) {
                header("Location: " . $pages[$role]);
                exit;
            }
            $erreur = "Rôle inconnu : contactez un administrateur.";
        } else {
            $erreur = "E-mail ou mot de passe incorrect.";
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
</body>
</html>