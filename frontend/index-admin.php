<?php
session_start();
require_once 'db.php';
if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: connexion.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_user_id'])) {
    $targetUserId = $_POST['toggle_user_id'];
    $stmt = $pdo->prepare('SELECT actif FROM utilisateur WHERE id = :id LIMIT
1'); $stmt->execute(['id' => $targetUserId]); $row = $stmt->fetch(); if ($row) {
$nouvelEtat = ((string) $row['actif'] === '1') ? 0 : 1; $upd =
$pdo->prepare('UPDATE utilisateur SET actif = :actif WHERE id = :id');
$upd->execute(['actif' => $nouvelEtat, 'id' => $targetUserId]); }
header('Location: index-admin.php'); exit; } if ($_SERVER['REQUEST_METHOD'] ===
'POST' && isset($_POST['toggle_quiz_id'])) { $targetQuizId =
$_POST['toggle_quiz_id']; $stmt = $pdo->prepare('SELECT actif FROM questionnaire
WHERE id = :id LIMIT 1'); $stmt->execute(['id' => $targetQuizId]); $row =
$stmt->fetch(); if ($row) { $nouvelEtat = ((string) $row['actif'] === '1') ? 0 :
1; $upd = $pdo->prepare('UPDATE questionnaire SET actif = :actif WHERE id =
:id'); $upd->execute(['actif' => $nouvelEtat, 'id' => $targetQuizId]); }
header('Location: index-admin.php'); exit; } $utilisateurs = $pdo->query(
'SELECT id, Nom, Prenom, mail, Role, derniere_connexion, actif FROM utilisateur
ORDER BY Nom ASC, Prenom ASC' )->fetchAll(); $questionnaires = $pdo->query(
'SELECT q.id, q.titre, q.statut, q.actif, q.date_creation, u.Nom, u.Prenom FROM
questionnaire q LEFT JOIN utilisateur u ON q.id_1 = u.id ORDER BY
q.date_creation DESC' )->fetchAll(); ?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Accueil admin QUIZZEO</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <main class="main-admin">
      <div class="accueil">
        <h1>Accueil</h1>
        <p>Bienvenue sur votre espace administrateur</p>
      </div>

      <section>
        <h2>Utilisateurs</h2>
        <table>
          <thead>
            <tr>
              <th>Nom</th>
              <th>Prénom</th>
              <th>E-mail</th>
              <th>Rôle</th>
              <th>Connexion</th>
              <th>Compte</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($utilisateurs)): ?>
            <tr>
              <td colspan="7">Aucun utilisateur enregistré.</td>
            </tr>
            <?php else: ?> <?php foreach ($utilisateurs as $u): ?> <?php
            $estActif = ((string) $u['actif'] === '1'); $estConnecte =
            !empty($u['derniere_connexion']); ?>
            <tr>
              <td data-label="Nom">
                <?= htmlspecialchars($u['Nom'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
              </td>
              <td data-label="Prénom">
                <?= htmlspecialchars($u['Prenom'] ?? '-', ENT_QUOTES, 'UTF-8')
                ?>
              </td>
              <td data-label="E-mail">
                <?= htmlspecialchars($u['mail'], ENT_QUOTES, 'UTF-8') ?>
              </td>
              <td data-label="Rôle">
                <?= htmlspecialchars($u['Role'], ENT_QUOTES, 'UTF-8') ?>
              </td>
              <td data-label="Connexion">
                <span class="badge <?= $estConnecte ? 'badge-vert' : '' ?>">
                  <?= $estConnecte ? 'Connecté' : 'Hors ligne' ?>
                </span>
              </td>
              <td data-label="Compte">
                <span
                  class="badge <?= $estActif ? 'badge-vert' : 'badge-rouge' ?> etat"
                >
                  <?= $estActif ? 'Actif' : 'Désactivé' ?>
                </span>
              </td>
              <td data-label="Action">
                <form
                  action="index-admin.php"
                  method="POST"
                  style="display: inline"
                >
                  <input
                    type="hidden"
                    name="toggle_user_id"
                    value="<?= htmlspecialchars($u['id'], ENT_QUOTES, 'UTF-8') ?>"
                  />
                  <button type="submit" class="btn-etat">
                    <?= $estActif ? 'Désactiver' : 'Activer' ?>
                  </button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?> <?php endif; ?>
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
            <?php if (empty($questionnaires)): ?>
            <tr>
              <td colspan="6">Aucun questionnaire enregistré.</td>
            </tr>
            <?php else: ?> <?php foreach ($questionnaires as $q): ?> <?php
            $quizActif = ((string) $q['actif'] === '1'); $createur =
            trim(($q['Prenom'] ?? '') . ' ' . ($q['Nom'] ?? '')); $dateFormatee
            = !empty($q['date_creation']) ? date('d/m/Y',
            strtotime($q['date_creation'])) : '-'; ?>
            <tr>
              <td data-label="Titre">
                <?= htmlspecialchars($q['titre'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
              </td>
              <td data-label="Créateur">
                <?= htmlspecialchars($createur !== '' ? $createur : '-',
                ENT_QUOTES, 'UTF-8') ?>
              </td>
              <td data-label="Date de création">
                <?= htmlspecialchars($dateFormatee, ENT_QUOTES, 'UTF-8') ?>
              </td>
              <td data-label="Statut">
                <span class="badge badge-orange">
                  <?= htmlspecialchars($q['statut'] ?? 'Brouillon', ENT_QUOTES,
                  'UTF-8') ?>
                </span>
              </td>
              <td data-label="Quizz">
                <span
                  class="badge <?= $quizActif ? 'badge-vert' : 'badge-rouge' ?> etat"
                >
                  <?= $quizActif ? 'Actif' : 'Désactivé' ?>
                </span>
              </td>
              <td data-label="Action">
                <form
                  action="index-admin.php"
                  method="POST"
                  style="display: inline"
                >
                  <input
                    type="hidden"
                    name="toggle_quiz_id"
                    value="<?= htmlspecialchars($q['id'], ENT_QUOTES, 'UTF-8') ?>"
                  />
                  <button type="submit" class="btn-etat">
                    <?= $quizActif ? 'Désactiver' : 'Activer' ?>
                  </button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?> <?php endif; ?>
          </tbody>
        </table>
      </section>
    </main>
    <?php include __DIR__ . '/footer.php'; ?>
  </body>
</html>
