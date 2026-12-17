<?php
session_start();
require_once __DIR__ . '/../backend/db.php';

// Page réservée aux administrateurs
if (!in_array($_SESSION['role'] ?? '', ['admin', 'administrateur'], true)) {
    header('Location: ../backend/connexion.php');
    exit;
}

$utilisateurs = $pdo->query(
    'SELECT id, Nom AS nom, Prenom AS prenom, COALESCE(Pseudo, Prenom) AS pseudo, mail, Role AS role, derniere_connexion, IFNULL(actif, 1) AS actif
     FROM utilisateur
     ORDER BY Prenom'
)->fetchAll();

$liste_quizz = $pdo->query(
    'SELECT questionnaire.id, questionnaire.titre, utilisateur.Prenom AS createur,
            questionnaire.date_creation, questionnaire.statut, questionnaire.actif
     FROM questionnaire
     JOIN utilisateur ON questionnaire.id_1 = utilisateur.id
     ORDER BY questionnaire.date_creation DESC'
)->fetchAll();

$noms_roles = [
    'ecole' => 'École',
    'entreprise' => 'Entreprise',
    'utilisateur' => 'Utilisateur',
    'admin' => 'Administrateur',
    'administrateur' => 'Administrateur',
];

$noms_statut = [
    'brouillon' => "En cours d'écriture",
    'publie' => 'Lancé',
    'termine' => 'Terminé',
];

$couleurs_statut = [
    'brouillon' => 'badge-orange',
    'publie' => 'badge-vert',
    'termine' => '',
];
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Accueil admin QUIZZEO</title>
    <link rel="stylesheet" href="style.css" />
    <style>
      /* E-mails sur une seule ligne (sur grand écran seulement) */
      @media (min-width: 900px) {
        td[data-label="E-mail"] {
          white-space: nowrap;
        }
      }
    </style>
  </head>
  <body>
    <main class="main-admin">
      <div class="accueil">
        <div>
          <h1>Accueil</h1>
          <p>Bienvenue <?= htmlspecialchars($_SESSION['prenom'] ?? '') ?> !</p>
          <p>Bienvenue sur votre espace administrateur</p>
        </div>
        <a href="../backend/deconnexion.php" class="btn-etat btn-deconnexion">Se déconnecter</a>
      </div>

      <section>
        <h2>Utilisateurs</h2>
        <table>
          <thead>
            <tr>
              <th>Nom</th>
              <th>Prénom</th>
              <th>Pseudo</th>
              <th>E-mail</th>
              <th>Rôle</th>
              <th>Dernière connexion</th>
              <th>Compte</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($utilisateurs as $utilisateur): ?>
            <tr>
              <td data-label="Nom"><?= htmlspecialchars($utilisateur['nom'] ?? '') ?></td>
              <td data-label="Prénom"><?= htmlspecialchars($utilisateur['prenom'] ?? '') ?></td>
              <td data-label="Pseudo"><?= htmlspecialchars($utilisateur['pseudo'] ?? '') ?></td>
              <td data-label="E-mail"><?= htmlspecialchars($utilisateur['mail']) ?></td>
              <td data-label="Rôle"><?= htmlspecialchars($noms_roles[$utilisateur['role']] ?? $utilisateur['role']) ?></td>
              <td data-label="Dernière connexion">
                <?= $utilisateur['derniere_connexion'] ? date('d/m/Y', strtotime($utilisateur['derniere_connexion'])) : 'Jamais' ?>
              </td>
              <td data-label="Compte">
                <span class="badge <?= $utilisateur['actif'] ? 'badge-vert' : 'badge-rouge' ?> etat"><?= $utilisateur['actif'] ? 'Actif' : 'Désactivé' ?></span>
              </td>
              <td data-label="Action">
                <button type="button" class="btn-etat" data-type="utilisateur" data-id="<?= htmlspecialchars($utilisateur['id']) ?>"><?= $utilisateur['actif'] ? 'Désactiver' : 'Activer' ?></button>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>

      <section>
        <h2>Quizz</h2>
        <table>
          <thead>
            <tr>
              <th>Titre</th>
              <th>Créateur</th>
              <th>Date de création</th>
              <th>Statut</th>
              <th>Quizz</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$liste_quizz): ?>
            <tr>
              <td colspan="6">Aucun quizz pour le moment</td>
            </tr>
            <?php endif; ?>
            <?php foreach ($liste_quizz as $quizz): ?>
            <tr>
              <td data-label="Titre"><?= htmlspecialchars($quizz['titre'] ?? '') ?></td>
              <td data-label="Créateur"><?= htmlspecialchars($quizz['createur'] ?? '') ?></td>
              <td data-label="Date de création"><?= date('d/m/Y', strtotime($quizz['date_creation'])) ?></td>
              <td data-label="Statut">
                <span class="badge <?= $couleurs_statut[$quizz['statut']] ?? '' ?>"><?= htmlspecialchars($noms_statut[$quizz['statut']] ?? $quizz['statut']) ?></span>
              </td>
              <td data-label="Quizz">
                <span class="badge <?= $quizz['actif'] ? 'badge-vert' : 'badge-rouge' ?> etat"><?= $quizz['actif'] ? 'Actif' : 'Désactivé' ?></span>
              </td>
              <td data-label="Action">
                <button type="button" class="btn-etat" data-type="questionnaire" data-id="<?= htmlspecialchars($quizz['id']) ?>"><?= $quizz['actif'] ? 'Désactiver' : 'Activer' ?></button>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>

    <script>
      document.querySelectorAll("button.btn-etat").forEach((bouton) => {
        bouton.addEventListener("click", async () => {
          const etat = bouton.closest("tr").querySelector(".etat");
          const nouvelEtat = etat.classList.contains("badge-vert") ? 0 : 1;

          bouton.disabled = true;
          try {
            const reponse = await fetch("../backend/basculer_actif.php", {
              method: "POST",
              credentials: "same-origin",
              headers: { "Content-Type": "application/x-www-form-urlencoded" },
              body: new URLSearchParams({
                type: bouton.dataset.type,
                id: bouton.dataset.id,
                actif: nouvelEtat,
              }),
            });

            if (!reponse.ok) {
              alert("Erreur " + reponse.status + " : " + (await reponse.text()));
              return;
            }

            // On ne met à jour l'affichage qu'après confirmation du serveur
            etat.classList.toggle("badge-vert", nouvelEtat === 1);
            etat.classList.toggle("badge-rouge", nouvelEtat === 0);
            etat.textContent = nouvelEtat ? "Actif" : "Désactivé";
            bouton.textContent = nouvelEtat ? "Désactiver" : "Activer";
          } catch (e) {
            alert("Impossible de contacter le serveur : " + e.message);
          } finally {
            bouton.disabled = false;
          }
        });
      });
    </script>
  </body>
</html>
