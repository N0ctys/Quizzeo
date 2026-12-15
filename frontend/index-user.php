<?php
// Données d'exemple, à remplacer par les requêtes SQL quand la connexion marchera
$utilisateur = [
    'pseudo' => 'Bernard',
    'mail' => 'lea.bernard@exemple.fr',
];

$participations = [
    ['titre' => 'Satisfaction client', 'createur' => 'Martin', 'date_' => '2026-12-11', 'note' => 12],
    ['titre' => 'Histoire de France', 'createur' => 'Dupont', 'date_' => '2026-12-05', 'note' => 15],
];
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
        <h1>Accueil</h1>
        <p>Bienvenue sur votre espace utilisateur</p>
      </div>

      <section>
        <h2>Répondre à un quizz</h2>
        <!-- à relier en php : retrouver le quizz grâce à son lien (jeton_lien) -->
        <form action="#" method="post" class="adhesion">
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
              <td data-label="Créateur"><?= htmlspecialchars($participation['createur']) ?></td>
              <td data-label="Répondu le"><?= date('d/m/Y', strtotime($participation['date_'])) ?></td>
              <td data-label="Note">
                <span class="badge badge-vert"><?= $participation['note'] ?> / 20</span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>

      <section>
        <h2>Mon profil</h2>
        <form action="#" method="post" class="adhesion form-profil">
          <div>
            <label for="pseudo">Pseudo</label>
            <input
              type="text"
              id="pseudo"
              name="pseudo"
              required
              maxlength="50"
              value="<?= htmlspecialchars($utilisateur['pseudo']) ?>"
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
            <label for="mdp">Nouveau mot de passe</label>
            <input
              type="password"
              id="mdp"
              name="mdp"
              autocomplete="new-password"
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
