<?php
session_start();
require_once __DIR__ . '/../backend/db.php';
require_once __DIR__ . '/../backend/verifier_role.php';

exiger_role(['entreprise']);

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
    'SELECT question.id_1 AS id_quizz, question.id, question.enonce, question.type
     FROM question
     JOIN questionnaire ON question.id_1 = questionnaire.id
     WHERE questionnaire.id_1 = ?
     ORDER BY question.ordre + 0'
);
$requete->execute([$user_id]);
$questions = $requete->fetchAll(PDO::FETCH_GROUP);

$requete = $pdo->prepare(
    'SELECT propose.id AS id_question, option_reponse.libelle, COUNT(choisit.id) AS nb
     FROM propose
     JOIN option_reponse ON propose.id_1 = option_reponse.id
     JOIN question ON propose.id = question.id
     JOIN questionnaire ON question.id_1 = questionnaire.id
     LEFT JOIN choisit ON choisit.id_1 = option_reponse.id
     WHERE questionnaire.id_1 = ?
     GROUP BY propose.id, option_reponse.id, option_reponse.libelle
     ORDER BY option_reponse.libelle'
);
$requete->execute([$user_id]);
$options = $requete->fetchAll(PDO::FETCH_GROUP);

$requete = $pdo->prepare(
    "SELECT reponse.id_2 AS id_question, reponse.texte_libre
     FROM reponse
     JOIN question ON reponse.id_2 = question.id
     JOIN questionnaire ON question.id_1 = questionnaire.id
     WHERE questionnaire.id_1 = ? AND reponse.texte_libre <> ''"
);
$requete->execute([$user_id]);
$textes = $requete->fetchAll(PDO::FETCH_GROUP);

$couleurs = ['#8c72b5', '#e8940c', '#5f4689', '#f25a5a', '#a32424'];
$totaux = [];

foreach ($options as $id_question => $liste) {
    $total = array_sum(array_column($liste, 'nb'));
    $debut = 0;

    foreach ($liste as $i => $option) {
        $part = $total > 0 ? $option['nb'] * 100 / $total : 0;
        $options[$id_question][$i]['part'] = $part;
        $options[$id_question][$i]['debut'] = $debut;
        $options[$id_question][$i]['couleur'] = $couleurs[$i] ?? '#a59db3';
        $debut += $part;
    }

    $totaux[$id_question] = $total;
}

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
    <title>Accueil entreprise QUIZZEO</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <main class="main-admin">
      <div class="accueil">
        <div>
          <h1>Accueil</h1>
          <p>Bienvenue <?= htmlspecialchars($_SESSION['prenom'] ?? '') ?> !</p>
          <p>Bienvenue sur votre espace entreprise</p>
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
        <h2>Résultats des sondages</h2>
        <?php if (empty($resultats)): ?>
        <p class="vide">Aucun résultat pour le moment.</p>
        <?php else: ?>
        <?php foreach ($resultats as $quizz): ?>
        <div class="card">
          <div class="qhead">
            <h3 class="qtitle"><?= htmlspecialchars($quizz['titre']) ?></h3>
            <span class="badge"><?= $quizz['nb_reponses'] ?> réponse<?= $quizz['nb_reponses'] > 1 ? 's' : '' ?></span>
          </div>
          <?php if ($quizz['nb_reponses'] == 0): ?>
          <p class="vide">Personne n'a encore répondu.</p>
          <?php else: ?>
          <div class="liste-questions">
            <?php foreach ($questions[$quizz['id']] ?? [] as $question): ?>
            <div>
              <h4><?= htmlspecialchars($question['enonce']) ?></h4>

              <?php if ($question['type'] === 'texte_libre'): ?>
              <ul class="liste-textes">
                <?php foreach ($textes[$question['id']] ?? [] as $texte): ?>
                <li><?= htmlspecialchars($texte['texte_libre']) ?></li>
                <?php endforeach; ?>
              </ul>

              <?php else: ?>
              <?php if ($question['type'] === 'choix_multiple'): ?>
              <p class="vide">Plusieurs réponses possibles</p>
              <?php endif; ?>
              <div class="resultat-cercle">
                <svg class="cercle" viewBox="0 0 42 42" role="img" aria-label="Répartition des réponses, détaillée dans la liste à côté">
                  <circle class="cercle-fond" cx="21" cy="21" r="15.9155" />
                  <?php foreach ($options[$question['id']] ?? [] as $option): ?>
                  <?php if ($option['part'] > 0): ?>
                  <?php $trait = $option['part'] < 100 ? max($option['part'] - 0.6, 0.4) : 100; ?>
                  <circle
                    class="cercle-part"
                    cx="21" cy="21" r="15.9155"
                    stroke="<?= $option['couleur'] ?>"
                    stroke-dasharray="<?= $trait ?> <?= 100 - $trait ?>"
                    stroke-dashoffset="<?= -$option['debut'] ?>"
                  ><title><?= htmlspecialchars($option['libelle']) ?> : <?= round($option['part']) ?> %</title></circle>
                  <?php endif; ?>
                  <?php endforeach; ?>
                  <text class="cercle-total" x="21" y="21.5"><?= $totaux[$question['id']] ?? 0 ?></text>
                  <text class="cercle-mot" x="21" y="26"><?= $question['type'] === 'choix_multiple' ? 'choix' : (($totaux[$question['id']] ?? 0) > 1 ? 'réponses' : 'réponse') ?></text>
                </svg>
                <ul class="legende">
                  <?php foreach ($options[$question['id']] ?? [] as $option): ?>
                  <li>
                    <span class="pastille" style="background-color: <?= $option['couleur'] ?>"></span>
                    <span><?= htmlspecialchars($option['libelle']) ?></span>
                    <strong><?= round($option['part']) ?> %</strong>
                  </li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <?php endif; ?>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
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
