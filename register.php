<?php
/*header('Content-Type: text/html; charset=utf-8');
 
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
 
    if ($nom === '') {
        $erreurs[] = "Le nom est obligatoire.";
    }
 
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
 
    if (!in_array($role, $roles_autorises, true)) {
        $erreurs[] = "Le rôle sélectionné n'est pas valide.";
    }
 
    if (empty($erreurs)) {
        $succes = true;
        // Ici, vous pouvez enregistrer en base de données (PDO) ou démarrer une session :
        // session_start();
        // $_SESSION['utilisateur'] = ['nom' => $nom, 'email' => $email, 'role' => $role];
    }
}*/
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

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  font-family: 'Inter', sans-serif;
  background-color: var(--bg-page);
  color: var(--text-main);
  line-height: 1.6;
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 2rem 1rem;
}

main {
  width: 100%;
  max-width: 480px;
  background-color: var(--bg-card);
  border-radius: 16px;
  padding: 2.5rem 2rem;
  box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.06), 0 4px 10px -2px rgba(15, 23, 42, 0.04);
  border: 1px solid #E2E8F0;
}

.tire-inscrption {
  text-align: center;
  margin-bottom: 2rem;
}

.tire-inscrption h1 {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-weight: 700;
  font-size: 1.875rem;
  color: var(--primary);
  margin-bottom: 0.5rem;
  letter-spacing: -0.02em;
}

.tire-inscrption p {
  font-size: 0.95rem;
  color: var(--text-muted);
}

section h2 {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-weight: 700;
  font-size: 1.2rem;
  color: var(--text-main);
  margin-bottom: 1.25rem;
  padding-bottom: 0.75rem;
  border-bottom: 1px solid #E2E8F0;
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
  background-color: var(--bg-page);
  border: 1px solid var(--border-color);
  border-radius: 10px;
  margin-bottom: 1.25rem;
  transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}

form.adhesion input::placeholder {
  color: #94A3B8;
}

form.adhesion input:focus,
form.adhesion select:focus {
  outline: none;
  background-color: var(--bg-card);
  border-color: var(--primary);
  box-shadow: 0 0 0 4px var(--focus-ring);
}

form.adhesion button,
form.adhesion input[type="submit"] {
  margin-top: 0.5rem;
  padding: 0.85rem 1.5rem;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-weight: 700;
  font-size: 1rem;
  color: #FFFFFF;
  background-color: var(--primary);
  border: none;
  border-radius: 10px;
  cursor: pointer;
  transition: background-color 0.2s ease, transform 0.1s ease;
}

form.adhesion button:hover,
form.adhesion input[type="submit"]:hover {
  background-color: var(--primary-hover);
}

form.adhesion button:active,
form.adhesion input[type="submit"]:active {
  transform: scale(0.99);
}
</style>
</head>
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
            placeholder="nom@exemple.fr"
        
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
            <option value="administrateur">Administrateur</option>
            <option value="ecole">École</option>
            <option value="entreprise">Entreprise</option>
            <option value="utilisateur">Utilisateur</option>
        </select>
        <button type="submit">Enregistrer</button>
    </form>
</section>

    </main>
</body>
</html>
