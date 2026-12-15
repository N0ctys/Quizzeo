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
    <style>:root {
  --primary: #2563EB;
  --primary-hover: #1D4ED8;
  --bg-page: #F8FAFC;
  --bg-card: #FFFFFF;
  --text-main: #0F172A;
  --text-muted: #475569;
  --border-color: #CBD5E1;
  --focus-ring: rgba(37, 99, 235, 0.2);
}

*:root {
  --primary: #7C3AED;
  --primary-hover: #6D28D9;
  --accent: #F59E0B;
  --bg-page: #0B1120;
  --bg-card: #151E32;
  --bg-input: #0F172A;
  --text-main: #F8FAFC;
  --text-muted: #94A3B8;
  --border-color: #334155;
  --focus-ring: rgba(124, 58, 237, 0.32);
}

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

h1 {
  display: inline-block;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-weight: 700;
  font-size: 1.95rem;
  margin-bottom: 0.5rem;
  letter-spacing: -0.02em;
  background: linear-gradient(135deg, var(--primary) 0%, #F43F5E 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  color: transparent;
}

body {
  font-family: 'Inter', sans-serif;
  background: radial-gradient(circle at top, rgba(124, 58, 237, 0.22), transparent 55%), var(--bg-page);
  color: var(--text-main);
  line-height: 1.6;
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 1rem 1rem;
}

main {
  width: 100%;
  max-width: 800px;
  background-color: var(--bg-card);
  border-radius: 18px;
  padding: 2.5rem 2rem;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.06);
  border: 1px solid var(--border-color);
}

.tire-inscrption {
  text-align: left;
  margin-bottom: 2rem;
}

.tire-inscrption h1 {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-weight: 700;
  font-size: 1.95rem;
  margin-bottom: 0.5rem;
  letter-spacing: -0.02em;
  filter: drop-shadow(0 0 18px rgba(124, 58, 237, 0.35));
}

.tire-inscrption p {
  font-size: 0.85rem;
  color: var(--text-muted);
  margin-bottom: 0.50rem;
}

section h2 {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-weight: 700;
  font-size: 1.2rem;
  color: var(--accent);
  margin-bottom: 1.25rem;
  padding-bottom: 0.75rem;
  border-bottom: 1px solid var(--border-color);
}

form.adhesion {
  display: flex;
  flex-direction: column;
}

form.adhesion label {
  font-size: 0.875rem;
  font-weight: 600;
  color: var(--text-main);
  margin-bottom: 0.4rem;
}

form.adhesion input,
form.adhesion select {
  width: 100%;
  padding: 0.75rem 1rem;
  font-family: 'Inter', sans-serif;
  font-size: 0.95rem;
  color: var(--text-main);
  background-color: var(--bg-input);
  border: 1px solid var(--border-color);
  border-radius: 10px;
  margin-bottom: 1.25rem;
  transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}

form.adhesion input::placeholder {
  color: #64748B;
}

form.adhesion input:focus,
form.adhesion select:focus {
  outline: none;
  background-color: #131C31;
  border-color: var(--primary);
  box-shadow: 0 0 0 4px var(--focus-ring);
}

form.adhesion button {
  margin-top: 0.5rem;
  padding: 0.85rem 1.5rem;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-weight: 700;
  font-size: 1rem;
  color: #FFFFFF;
  background: linear-gradient(135deg, var(--primary) 0%, #F43F5E 100%);
  border: none;
  border-radius: 10px;
  cursor: pointer;
  box-shadow: 0 10px 24px rgba(124, 58, 237, 0.35);
  transition: background-color 0.2s ease, transform 0.1s ease, box-shadow 0.2s ease;
}

form.adhesion button:hover {
  background: linear-gradient(135deg, var(--primary-hover) 0%, #E11D48 100%);
  box-shadow: 0 12px 28px rgba(244, 63, 94, 0.35);
}

form.adhesion button:active {
  transform: scale(0.99);
}
.captcha-box {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background-color: var(--bg-input);
  border: 1px solid var(--border-color);
  border-radius: 10px;
  padding: 0.75rem 1rem;
  margin-bottom: 1.25rem;
}

form.adhesion .captcha-check {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin: 0;
  cursor: pointer;
}

form.adhesion .captcha-check input {
  width: 20px;
  height: 20px;
  padding: 0;
  margin: 0;
  accent-color: var(--primary);
}

.captcha-logo {
  font-size: 0.75rem;
  color: var(--text-muted);
}

.captcha-overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.6);
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.captcha-overlay.open {
  display: flex;
}

.captcha-modal {
  width: 100%;
  max-width: 320px;
  background-color: var(--bg-card);
  border: 1px solid var(--border-color);
  border-radius: 14px;
  padding: 1.5rem;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
}

.captcha-modal p {
  margin-bottom: 0.75rem;
}

.captcha-modal .captcha-title {
  font-weight: 700;
  color: var(--accent);
}

.captcha-actions {
  display: flex;
  gap: 0.5rem;
  justify-content: flex-end;
}

form.adhesion .captcha-actions button {
  margin-top: 0;
  padding: 0.6rem 1rem;
  font-size: 0.9rem;
  box-shadow: none;
}

form.adhesion .captcha-actions #captchaCancel {
  background: transparent;
  border: 1px solid var(--border-color);
  color: var(--text-muted);
}
</style>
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
    <main> 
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





