<?php
session_start();
require_once __DIR__ . '/../backend/db.php';
require_once __DIR__ . '/../backend/verifier_role.php';

exiger_role(['ecole']);

$user_id = $_SESSION['user_id'];
$quizz_cree = $_SESSION['quizz_cree'] ?? null;
unset($_SESSION['quizz_cree']);

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$requete = $pdo->prepare(
    'SELECT questionnaire.id, questionnaire.titre, questionnaire.date_creation, questionnaire.statut,
            IFNULL(questionnaire.actif, 1) AS actif, questionnaire.jeton_lien, COUNT(participation.id) AS nb_reponses
     FROM questionnaire
     LEFT JOIN participation ON participation.id_1 = questionnaire.id
     WHERE questionnaire.id_1 = ?
     GROUP BY questionnaire.id
     ORDER BY questionnaire.date_creation DESC'
);
$requete->execute([$user_id]);
$mes_quizz = $requete->fetchAll();

$resultats = array_filter($mes_quizz, fn($quizz) => $quizz['statut'] !== 'brouillon');

$requete = $pdo->prepare(
    'SELECT participation.id_1 AS id_quizz, utilisateur.Prenom AS pseudo, participation.date_, participation.note
     FROM participation
     JOIN questionnaire ON participation.id_1 = questionnaire.id
     JOIN utilisateur ON participation.id_2 = utilisateur.id
     WHERE questionnaire.id_1 = ?
     ORDER BY participation.note DESC, utilisateur.Prenom'
);
$requete->execute([$user_id]);
$eleves = $requete->fetchAll(PDO::FETCH_GROUP);

$noms_statut = [
    'brouillon' => "En cours d'écriture",
    'publie' => 'en cours',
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
    <title>Accueil école QUIZZEO</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <main class="main-admin">
      <div class="accueil">
        <div>
          <h1>Accueil</h1>
          <p>Bienvenue <?= htmlspecialchars($_SESSION['prenom'] ?? '') ?> !</p>
          <p>Bienvenue sur votre espace école</p>
        </div>
        <a href="../backend/deconnexion.php" class="btn-etat btn-deconnexion">Se déconnecter</a>
      </div>

      <?php if ($quizz_cree): ?>
      <div class="ok">
        Quizz « <?= htmlspecialchars($quizz_cree['titre']) ?> » <?= $quizz_cree['modifie'] ? 'modifié' : 'créé' ?>.<br>
        <?php if ($quizz_cree['statut'] === 'publie'): ?>
        Lien de partage : <code><?= htmlspecialchars($quizz_cree['lien']) ?></code>
        <?php else: ?>
        Cliquez sur « Lancer » pour pouvoir le partager.
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <section>
        <h2>Mes quizz</h2>
        <a href="../backend/creer_questionnaire.php" class="btn-creer">
          Créer un quizz
        </a>
        <?php if (empty($mes_quizz)): ?>
        <p class="vide">Aucun quizz pour le moment.</p>
        <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>Titre</th>
              <th>Date de création</th>
              <th>Statut</th>
              <th>Réponses</th>
              <th>Quizz</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($mes_quizz as $quizz): ?>
            <tr>
              <td data-label="Titre"><?= htmlspecialchars($quizz['titre']) ?></td>
              <td data-label="Date de création"><?= date('d/m/Y', strtotime($quizz['date_creation'])) ?></td>
              <td data-label="Statut">
                <span class="badge <?= $couleurs_statut[$quizz['statut']] ?? '' ?>"><?= htmlspecialchars($noms_statut[$quizz['statut']] ?? $quizz['statut']) ?></span>
              </td>
              <td data-label="Réponses"><?= $quizz['nb_reponses'] ?></td>
              <td data-label="Quizz">
                <span class="badge <?= $quizz['actif'] ? 'badge-vert' : 'badge-rouge' ?>"><?= $quizz['actif'] ? 'Actif' : 'Désactivé' ?></span>
              </td>
              <td data-label="Action">
                <?php if ($quizz['statut'] === 'termine'): ?>
                -
                <?php else: ?>
                <form action="../backend/changer_statut.php" method="post" class="actions">
                  <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>" />
                  <input type="hidden" name="id_quizz" value="<?= htmlspecialchars($quizz['id']) ?>" />
                  <?php if ($quizz['statut'] === 'brouillon'): ?>
                  <a href="../backend/creer_questionnaire.php?id=<?= urlencode($quizz['id']) ?>" class="btn-etat">Modifier</a>
                  <button type="submit" name="action" value="lancer" class="btn-etat">Lancer</button>
                  <?php else: ?>
                  <button type="button" class="btn-etat btn-lien" data-lien="../backend/repondre.php?token=<?= htmlspecialchars($quizz['jeton_lien']) ?>">Copier le lien</button>
                  <button type="submit" name="action" value="terminer" class="btn-etat" onclick="return confirm('Terminer ce quizz ? Plus personne ne pourra y répondre.')">Terminer</button>
                  <?php endif; ?>
                </form>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </section>

      <section>
        <h2>Résultats des quizz</h2>
        <?php if (empty($resultats)): ?>
        <p class="vide">Aucun résultat pour le moment.</p>
        <?php else: ?>
        <div class="liste-box">
          <?php foreach ($resultats as $quizz): ?>
          <div class="card">
            <div class="qhead">
              <h3 class="qtitle"><?= htmlspecialchars($quizz['titre']) ?></h3>
              <span class="badge"><?= $quizz['nb_reponses'] ?> réponse<?= $quizz['nb_reponses'] > 1 ? 's' : '' ?></span>
            </div>
            <?php if (empty($eleves[$quizz['id']])): ?>
            <p class="vide">Personne n'a encore répondu.</p>
            <?php else: ?>
            <ul class="liste-notes">
              <?php foreach ($eleves[$quizz['id']] as $eleve): ?>
              <li>
                <span>
                  <?= htmlspecialchars($eleve['pseudo'] ?? '-') ?>
                  <small>le <?= date('d/m/Y', strtotime($eleve['date_'])) ?></small>
                </span>
                <span class="badge badge-vert"><?= $eleve['note'] ?> / 20</span>
              </li>
              <?php endforeach; ?>
            </ul>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>

    <script>
      document.querySelectorAll(".btn-lien").forEach((bouton) => {
        bouton.addEventListener("click", async () => {
          const lien = new URL(bouton.dataset.lien, location.href).href;
          try {
            await navigator.clipboard.writeText(lien);
            bouton.textContent = "Copié !";
          } catch {
            prompt("Lien du quizz à copier :", lien);
          }
        });
      });
    </script>
  </body>
</html>
