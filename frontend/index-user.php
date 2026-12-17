<?php
session_start();
require_once __DIR__ . '/../backend/db.php';
require_once __DIR__ . '/../backend/verifier_role.php';

exiger_role(['utilisateur']);

$user_id = $_SESSION['user_id'];

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if (is_string($_POST['lien'] ?? null)) {
    parse_str((string) parse_url($_POST['lien'], PHP_URL_QUERY), $parametres);
    $token = is_string($parametres['token'] ?? null) ? $parametres['token'] : '';
    header('Location: ../backend/repondre.php?token=' . urlencode($token));
    exit;
}

$requete = $pdo->prepare('SELECT Prenom AS pseudo, mail FROM utilisateur WHERE id = ?');
$requete->execute([$user_id]);
$utilisateur = $requete->fetch() ?: ['pseudo' => '', 'mail' => ''];

$erreur_profil = '';
$profil_ok = !empty($_SESSION['profil_ok']);
unset($_SESSION['profil_ok']);

if (is_string($_POST['pseudo'] ?? null)) {
    $champs = array_map(fn($champ) => is_string($champ) ? $champ : '', $_POST);
    $pseudo = trim($champs['pseudo']);
    $email = trim($champs['email'] ?? '');
    $mdp = $champs['mdp'] ?? '';

    $utilisateur = ['pseudo' => $pseudo, 'mail' => $email];

    if (!hash_equals($_SESSION['csrf'], $champs['csrf'] ?? '')) {
        $erreur_profil = 'Jeton de sécurité invalide, réessayez.';
    } elseif ($pseudo === '' || mb_strlen($pseudo) > 50) {
        $erreur_profil = 'Le pseudo est obligatoire (50 caractères maximum).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 200) {
        $erreur_profil = 'Adresse e-mail invalide.';
    } elseif ($mdp !== '' && (mb_strlen($mdp) < 8 || !preg_match('/[^A-Za-z0-9]/', $mdp))) {
        $erreur_profil = 'Le mot de passe doit contenir 8 caractères minimum, dont au moins 1 caractère spécial.';
    } elseif ($mdp !== ($champs['mdp_confirmation'] ?? '')) {
        $erreur_profil = 'Les deux mots de passe ne sont pas identiques.';
    } else {
        $requete = $pdo->prepare('SELECT id FROM utilisateur WHERE mail = ? AND id <> ?');
        $requete->execute([$email, $user_id]);

        if ($requete->fetch()) {
            $erreur_profil = 'Cette adresse e-mail est déjà utilisée.';
        } else {
            $requete = $pdo->prepare('UPDATE utilisateur SET Prenom = ?, mail = ? WHERE id = ?');
            $requete->execute([$pseudo, $email, $user_id]);

            if ($mdp !== '') {
                $requete = $pdo->prepare('UPDATE utilisateur SET mdp = ? WHERE id = ?');
                $requete->execute([password_hash($mdp, PASSWORD_DEFAULT), $user_id]);
            }

            $_SESSION['prenom'] = $pseudo;
            $_SESSION['profil_ok'] = true;
            header('Location: index-user.php#profil');
            exit;
        }
    }
}

$requete = $pdo->prepare(
    'SELECT questionnaire.titre, utilisateur.Prenom AS createur, utilisateur.Role AS role_createur,
            participation.date_, participation.note
     FROM participation
     JOIN questionnaire ON participation.id_1 = questionnaire.id
     JOIN utilisateur ON questionnaire.id_1 = utilisateur.id
     WHERE participation.id_2 = ?
     ORDER BY participation.date_ DESC'
);
$requete->execute([$user_id]);
$participations = $requete->fetchAll();
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Accueil utilisateur QUIZZEO</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <main class="main-admin">
      <div class="accueil">
        <div>
          <h1>Accueil</h1>
          <p>Bienvenue <?= htmlspecialchars($_SESSION['prenom'] ?? '') ?> !</p>
          <p>Bienvenue sur votre espace utilisateur</p>
        </div>
        <a href="../backend/deconnexion.php" class="btn-etat btn-deconnexion">Se déconnecter</a>
      </div>

      <section>
        <h2>Répondre à un quizz</h2>
        <form action="index-user.php" method="post" class="adhesion">
          <label for="lien">Lien du quizz</label>
          <div class="ligne-lien">
            <input
              type="url"
              id="lien"
              name="lien"
              required
              placeholder="Collez ici le lien reçu"
            />
            <button type="submit">Accéder au quizz</button>
          </div>
        </form>
      </section>

      <section>
        <h2>Quizz déjà répondus</h2>
        <?php if (empty($participations)): ?>
        <p class="vide">Vous n'avez répondu à aucun quizz pour le moment.</p>
        <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>Titre</th>
              <th>Créateur</th>
              <th>Répondu le</th>
              <th>Note</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($participations as $participation): ?>
            <tr>
              <td data-label="Titre"><?= htmlspecialchars($participation['titre']) ?></td>
              <td data-label="Créateur"><?= htmlspecialchars($participation['createur'] ?? '-') ?></td>
              <td data-label="Répondu le"><?= date('d/m/Y', strtotime($participation['date_'])) ?></td>
              <td data-label="Note">
                <?php if ($participation['role_createur'] === 'entreprise'): ?>
                <span class="badge">Sondage</span>
                <?php else: ?>
                <span class="badge badge-vert"><?= $participation['note'] ?> / 20</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </section>

      <section id="profil">
        <h2>Mon profil</h2>
        <?php if ($erreur_profil !== ''): ?>
        <p class="erreur"><?= htmlspecialchars($erreur_profil) ?></p>
        <?php elseif ($profil_ok): ?>
        <p class="succes">Votre profil est enregistré.</p>
        <?php endif; ?>
        <form action="index-user.php#profil" method="post" class="adhesion form-profil">
          <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>" />
          <div>
            <label for="pseudo">Pseudo</label>
            <input
              type="text"
              id="pseudo"
              name="pseudo"
              required
              maxlength="50"
              value="<?= htmlspecialchars($utilisateur['pseudo'] ?? '') ?>"
            />
          </div>
          <div>
            <label for="email">E-mail</label>
            <input
              type="email"
              id="email"
              name="email"
              required
              value="<?= htmlspecialchars($utilisateur['mail']) ?>"
            />
          </div>
          <div>
            <label for="mdp">Nouveau mot de passe (8 caractères + 1 spécial)</label>
            <input
              type="password"
              id="mdp"
              name="mdp"
              autocomplete="new-password"
              minlength="8"
              pattern="(?=.*[^A-Za-z0-9]).{8,}"
              title="8 caractères minimum, dont au moins 1 caractère spécial (ex : ! @ # $ %)"
              placeholder="Laisser vide pour ne pas changer"
            />
          </div>
          <div>
            <label for="mdp_confirmation">Confirmer le mot de passe</label>
            <input
              type="password"
              id="mdp_confirmation"
              name="mdp_confirmation"
              autocomplete="new-password"
            />
          </div>
          <button type="submit">Enregistrer</button>
        </form>
      </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
  </body>
</html>
