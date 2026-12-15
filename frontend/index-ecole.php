<?php
// Données d'exemple, à remplacer par les requêtes SQL quand la connexion marchera
$mes_quizz = [
    ['titre' => 'Les bases du HTML', 'date_creation' => '2026-12-14', 'statut' => "En cours d'écriture", 'nb_reponses' => 0, 'actif' => true],
    ['titre' => 'Histoire de France', 'date_creation' => '2026-12-02', 'statut' => 'Terminé', 'nb_reponses' => 3, 'actif' => false],
];

$resultats = [
    [
        'titre' => 'Histoire de France',
        'participations' => [
            ['pseudo' => 'Moreau', 'date_' => '2026-12-04', 'note' => 18],
            ['pseudo' => 'Bernard', 'date_' => '2026-12-05', 'note' => 15],
            ['pseudo' => 'Petit', 'date_' => '2026-12-05', 'note' => 11],
        ],
    ],
];

$couleurs_statut = [
    "En cours d'écriture" => 'badge-orange',
    'Lancé' => 'badge-vert',
    'Terminé' => '',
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
        <h1>Accueil</h1>
        <p>Bienvenue sur votre espace école</p>
      </div>

      <section>
        <h2>Mes quizz</h2>
        <a href="../backend/creer_questionnaire.php" class="btn-creer">
          Créer un quizz
        </a>
        <table>
          <thead>
            <tr>
              <th>Titre</th>
              <th>Date de création</th>
              <th>Statut</th>
              <th>Réponses</th>
              <th>Quizz</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($mes_quizz as $quizz): ?>
            <tr>
              <td data-label="Titre"><?= htmlspecialchars($quizz['titre']) ?></td>
              <td data-label="Date de création"><?= date('d/m/Y', strtotime($quizz['date_creation'])) ?></td>
              <td data-label="Statut">
                <span class="badge <?= $couleurs_statut[$quizz['statut']] ?? '' ?>"><?= htmlspecialchars($quizz['statut']) ?></span>
              </td>
              <td data-label="Réponses"><?= $quizz['nb_reponses'] ?></td>
              <td data-label="Quizz">
                <span class="badge <?= $quizz['actif'] ? 'badge-vert' : 'badge-rouge' ?>"><?= $quizz['actif'] ? 'Actif' : 'Désactivé' ?></span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>

      <section>
        <h2>Résultats des quizz terminés</h2>
        <?php foreach ($resultats as $resultat): ?>
        <h3><?= htmlspecialchars($resultat['titre']) ?></h3>
        <table>
          <thead>
            <tr>
              <th>Pseudo</th>
              <th>Répondu le</th>
              <th>Note</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($resultat['participations'] as $participation): ?>
            <tr>
              <td data-label="Pseudo"><?= htmlspecialchars($participation['pseudo']) ?></td>
              <td data-label="Répondu le"><?= date('d/m/Y', strtotime($participation['date_'])) ?></td>
              <td data-label="Note">
                <span class="badge badge-vert"><?= $participation['note'] ?> / 20</span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php endforeach; ?>
      </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
  </body>
</html>
