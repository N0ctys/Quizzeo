<?php
header('Content-Type: text/html; charset=utf-8');
session_start(); // AJOUT
 
$erreurs = [];
$succes = false;
$nom = '';
$email = '';
$role = '';
 
$roles_autorises = ['Administrateur', 'Ecole', 'Entreprise', 'Utilisateur'];
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['Nom'] ?? $_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = trim($_POST['Rôles'] ?? $_POST['roles'] ?? '');
    $captcha = trim($_POST['captcha'] ?? ''); 
 
    if ($nom === '') {
        $erreurs[] = "Le nom est obligatoire.";
    }
 
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
 
    if (!in_array($role, $roles_autorises, true)) {
        $erreurs[] = "Le rôle sélectionné n'est pas valide.";
    }

    
    if (!ctype_digit($captcha) || !isset($_SESSION['captcha_reponse']) || (int)$captcha !== $_SESSION['captcha_reponse']) {
        $erreurs[] = "Captcha incorrect, réessaie.";
    }
 
}


$a = random_int(1, 9);
$b = random_int(1, 9);
$_SESSION['captcha_reponse'] = $a + $b;
$question = "$a + $b";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription QUIZZEO</title>
    <link rel="stylesheet" href="../frontend/style.css">
</head>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form    = document.querySelector('form.adhesion');
    var box     = document.querySelector('.captcha-box');
    var check   = document.getElementById('captchaCheck');
    var overlay = document.getElementById('captchaOverlay');
    var input   = document.getElementById('captcha');
    var valide  = false;

    function ouvrir() {
        overlay.classList.add('open');
        input.focus();
    }

    function fermer() {
        overlay.classList.remove('open');
    }

    
    box.addEventListener('click', function (e) {
        e.preventDefault();
        if (!valide) ouvrir();
    });

    document.getElementById('captchaOk').addEventListener('click', function () {
        if (input.value.trim() === '') {
            input.focus();
            return;
        }
       document.getElementById('captchaOk').addEventListener('click', function () {
    if (input.value.trim() === '') {
        input.focus();
        return;
    }

    
    if (parseInt(input.value, 10) !== <?= $_SESSION['captcha_reponse'] ?>) {
        alert('Captcha incorrect.');
        input.focus();
        input.select();
        return;
    }

    valide = true;
    check.checked = true;
    fermer();
});;
    });

    document.getElementById('captchaCancel').addEventListener('click', function () {
        valide = false;
        check.checked = false;
        fermer();
    });

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('captchaOk').click();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') fermer();
    });

    form.addEventListener('submit', function (e) {
        if (!valide) {
            e.preventDefault();
            ouvrir();
        }
    });
});
</script>
<body>
    <main class="main-inscription"> 
        <div class="tire-inscrption">  
            <h1>Inscription</h1>
            <p>Remplissez le formulaire d'inscription afin de pouvour faire le quizz</p>
        <section>
    <form action="#" class="adhesion">
        <label for="prenom">Votre prénom</label>
        <input
            type="text"
            id="prenom"
            name="prenom"
            required
            placeholder="Alexandrelebg59"
        />

        <label for="email">Votre E-mail</label>
        <input
    type="email"
    id="email"
    name="email"
    required
    pattern="[^@\s]+@[^@\s]+\.[a-zA-Z]{2,}"
    title="L'e-mail doit se terminer par une extension (ex : .fr, .com)"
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
    <div class="captcha-modal" role="dialog" aria-modal="true">
        <p class="captcha-title">Vérification</p>
        <p>Combien font <strong><?= $question ?></strong> ?</p>
        <input
            type="text"
            id="captcha"
            name="captcha"
            inputmode="numeric"
            autocomplete="off"
            placeholder="Ta réponse"
        />
        <div class="captcha-actions">
            <button type="button" id="captchaCancel">Annuler</button>
            <button type="button" id="captchaOk">Valider</button>
        </div>
    </div>
</div>
        
        <button type="submit">Enregistrer</button>
    </form>
</section>

    </main>
</body>
</html>





