<?php
session_start();

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $mdp = $_POST["mdp"] ?? "";

    if ($email === "" || $mdp === "") {
        $erreur = "Merci de remplir tous les champs.";
    } else {
        // TODO : récupérer l'utilisateur en base de données avec cet e-mail
        // $user = ... (requête préparée PDO)
        // if ($user && password_verify($mdp, $user["mot_de_passe"])) {
        //     $_SESSION["user_id"] = $user["id"];
        //     header("Location: index.php");
        //     exit;
        // } else {
        //     $erreur = "E-mail ou mot de passe incorrect.";
        // }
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