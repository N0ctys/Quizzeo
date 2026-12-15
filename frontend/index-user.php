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
            <!-- à remplacer par une boucle dans php, pour afficher une ligne tr
            par participation de l'utilisateur connecté -->
            <tr>
              <td data-label="Titre">Satisfaction client</td>
              <td data-label="Créateur">Martin</td>
              <td data-label="Répondu le">11/12/2026</td>
              <td data-label="Note">
                <span class="badge badge-vert">12 / 20</span>
              </td>
            </tr>
            <tr>
              <td data-label="Titre">Histoire de France</td>
              <td data-label="Créateur">Dupont</td>
              <td data-label="Répondu le">05/12/2026</td>
              <td data-label="Note">
                <span class="badge badge-vert">15 / 20</span>
              </td>
            </tr>
          </tbody>
        </table>
      </section>

      <section>
        <h2>Mon profil</h2>
        <!-- à relier en php : pré-remplir avec les infos de l'utilisateur connecté -->
        <form action="#" method="post" class="adhesion form-profil">
          <div>
            <label for="pseudo">Pseudo</label>
            <input
              type="text"
              id="pseudo"
              name="pseudo"
              required
              maxlength="50"
              value="Bernard"
            />
          </div>
          <div>
            <label for="email">E-mail</label>
            <input
              type="email"
              id="email"
              name="email"
              required
              value="lea.bernard@exemple.fr"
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
