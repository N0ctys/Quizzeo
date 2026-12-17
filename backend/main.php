<?php
session_start();
require_once 'db.php';

$message = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $roles = $_POST['roles'] ?? 'utilisateur';
    $captcha = trim($_POST['captcha'] ?? '');

    $rolesAutorises = ['ecole', 'entreprise', 'utilisateur'];

    if ($nom === '' || $prenom === '' || $pseudo === '' || $email === '' || $password === '') {
        $erreur = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Adresse e-mail invalide.';
    } elseif (mb_strlen($password) < 8 || !preg_match('/[^A-Za-z0-9]/', $password)) {
        $erreur = 'Le mot de passe doit contenir 8 caractères minimum, dont au moins 1 caractère spécial.';
    } elseif (!in_array($roles, $rolesAutorises, true)) {
        $erreur = 'Rôle invalide.';
    } elseif (!isset($_SESSION['captcha_reponse']) || $captcha !== (string) $_SESSION['captcha_reponse']) {
        $erreur = 'Captcha incorrect, réessayez.';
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
                    'INSERT INTO utilisateur (id, mail, Nom, Prenom, Pseudo, mdp, derniere_connexion, Role, actif)
                     VALUES (:id, :mail, :nom, :prenom, :pseudo, :mdp, :derniere_connexion, :role, :actif)'
                );
                $stmt->execute([
                    'id' => $id,
                    'mail' => $email,
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'pseudo' => $pseudo,
                    'mdp' => $passwordHash,
                    'derniere_connexion' => null,
                    'role' => $roles,
                    'actif' => $actif,
                ]);
                $_SESSION['flash_succes'] = 'Inscription réussie, vous pouvez maintenant vous connecter.';
                header('Location: connexion.php');
                exit;
            }
        } catch (PDOException $e) {
            $erreur = "Erreur lors de l'enregistrement en base de données.";
        }
    }
}

$a = random_int(1, 9);
$b = random_int(1, 9);
$_SESSION['captcha_reponse'] = $a + $b;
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
            <form action="main.php" method="POST" class="adhesion">
                <label for="nom">Votre nom</label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    required
                    placeholder="Dupont"
                />

                <label for="prenom">Votre prénom</label>
                <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    required
                    placeholder="Alexandre"
                />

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
                    minlength="8"
                    pattern="(?=.*[^A-Za-z0-9]).{8,}"
                    title="8 caractères minimum, dont au moins 1 caractère spécial (ex : ! @ # $ %)"
                    placeholder="8 caractères + 1 spécial"
                />

                <label for="roles">Votre rôle</label>
                <select name="roles" id="roles">
                    <option value="ecole">École</option>
                    <option value="entreprise">Entreprise</option>
                    <option value="utilisateur">Utilisateur</option>
                </select>

                <div class="captcha-box">
                    <label class="captcha-check">
                        <input type="checkbox" id="captchaCheck" />
                        <span>Je ne suis pas un robot</span>
                    </label>
                    <span class="captcha-logo">Quizzeo</span>
                </div>

                <div class="captcha-overlay" id="captchaOverlay">
                    <div class="captcha-modal" role="dialog" aria-modal="true" aria-labelledby="captchaTitre">
                        <p class="captcha-title" id="captchaTitre">Vérification</p>
                        <label for="captcha">Combien font <?= $a ?> + <?= $b ?> ?</label>
                        <input
                            type="text"
                            id="captcha"
                            name="captcha"
                            inputmode="numeric"
                            autocomplete="off"
                            placeholder="Votre réponse"
                        />
                        <p class="erreur" id="captchaErreur" hidden>Mauvaise réponse, réessayez.</p>
                        <div class="captcha-actions">
                            <button type="button" id="captchaCancel">Annuler</button>
                            <button type="button" id="captchaOk">Valider</button>
                        </div>
                    </div>
                </div>

                <button type="submit">Enregistrer</button>
            </form>

            <p class="lien-inscription">
                Déjà un compte ? <a href="connexion.php">Se connecter</a>
            </p>
        </section>
    </main>
    <?php include __DIR__ . '/../frontend/footer.php'; ?>

    <script>
        const form = document.querySelector("form.adhesion");
        const check = document.getElementById("captchaCheck");
        const overlay = document.getElementById("captchaOverlay");
        const reponse = document.getElementById("captcha");
        const erreur = document.getElementById("captchaErreur");
        let valide = false;

        function ouvrir() {
            overlay.classList.add("open");
            reponse.focus();
        }

        function fermer() {
            overlay.classList.remove("open");
        }

        function valider() {
            valide = Number(reponse.value) === <?= $a + $b ?>;
            check.checked = valide;
            erreur.hidden = valide;
            if (valide) {
                fermer();
            } else {
                reponse.select();
            }
        }

        document.querySelector(".captcha-box").addEventListener("click", (e) => {
            e.preventDefault();
            if (!valide) ouvrir();
        });

        document.getElementById("captchaOk").addEventListener("click", valider);
        document.getElementById("captchaCancel").addEventListener("click", fermer);

        reponse.addEventListener("keydown", (e) => {
            if (e.key === "Enter") {
                e.preventDefault();
                valider();
            }
        });

        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape") fermer();
        });

        form.addEventListener("submit", (e) => {
            if (!valide) {
                e.preventDefault();
                ouvrir();
            }
        });
    </script>
</body>
</html>