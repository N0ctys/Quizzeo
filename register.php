<?php
header('Content-Type: text/html; charset=utf-8');
 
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
}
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
</section>

    </main>
</body>
</html>
