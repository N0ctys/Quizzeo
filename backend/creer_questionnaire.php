<?php
// creer_questionnaire.php
session_start();

/* ---------- CONFIG BDD ---------- */
$dsn  = 'mysql:host=localhost;port=3306;dbname=bdd_form;charset=utf8mb4';
$user = 'root';
$pass = '';
$pdo  = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

/* ---------- UTILISATEUR CONNECTÉ ----------
   Adaptez selon votre système de connexion : on attend
   $_SESSION['user_id'] = utilisateur.id et $_SESSION['role']. */
if (empty($_SESSION['user_id'])) {
    http_response_code(403);
    exit('Vous devez être connecté pour créer un questionnaire.');
}
$userId = $_SESSION['user_id'];

/* ---------- CSRF ---------- */
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function newId(): string { return bin2hex(random_bytes(16)); } // 32 caractères

$erreurs = [];
$succes  = null;

/* ---------- TRAITEMENT DU FORMULAIRE ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $erreurs[] = 'Jeton de sécurité invalide.';
    }

    $titre     = trim($_POST['titre'] ?? '');
    $statut    = in_array($_POST['statut'] ?? '', ['brouillon', 'publie'], true) ? $_POST['statut'] : 'brouillon';
    $questions = $_POST['questions'] ?? [];

    if ($titre === '' || mb_strlen($titre) > 50) {
        $erreurs[] = 'Le titre est obligatoire (50 caractères maximum).';
    }
    if (!is_array($questions) || count($questions) === 0) {
        $erreurs[] = 'Ajoutez au moins une question.';
    }

    $typesValides = ['choix_unique', 'choix_multiple', 'texte_libre'];

    // Validation des questions
    foreach ($questions as $i => $q) {
        $n = $i + 1;
        $enonce = trim($q['enonce'] ?? '');
        $type   = $q['type'] ?? '';
        if ($enonce === '' || mb_strlen($enonce) > 50) {
            $erreurs[] = "Question $n : énoncé obligatoire (50 caractères max).";
        }
        if (!in_array($type, $typesValides, true)) {
            $erreurs[] = "Question $n : type invalide.";
            continue;
        }
        if ($type !== 'texte_libre') {
            $opts = array_filter($q['options'] ?? [], fn($o) => trim($o['libelle'] ?? '') !== '');
            if (count($opts) < 2) {
                $erreurs[] = "Question $n : au moins 2 options sont nécessaires.";
            }
            foreach ($opts as $o) {
                if (mb_strlen(trim($o['libelle'])) > 50) {
                    $erreurs[] = "Question $n : une option dépasse 50 caractères.";
                }
            }
        }
    }

    // Enregistrement
    if (!$erreurs) {
        try {
            $pdo->beginTransaction();

            $idQuestionnaire = newId();
            $jeton           = bin2hex(random_bytes(16));

            $pdo->prepare(
                'INSERT INTO questionnaire (id, titre, statut, actif, jeton_lien, date_creation, id_1)
                 VALUES (?, ?, ?, ?, ?, CURDATE(), ?)'
            )->execute([$idQuestionnaire, $titre, $statut, '1', $jeton, $userId]);

            $insQuestion = $pdo->prepare(
                'INSERT INTO question (id, enonce, type, points, ordre, id_1) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $insOption  = $pdo->prepare(
                'INSERT INTO option_reponse (id, libelle, est_correcte) VALUES (?, ?, ?)'
            );
            $insPropose = $pdo->prepare('INSERT INTO propose (id, id_1) VALUES (?, ?)');

            $ordre = 1;
            foreach ($questions as $q) {
                $idQuestion = newId();
                $points     = max(0, (int)($q['points'] ?? 1));

                $insQuestion->execute([
                    $idQuestion, trim($q['enonce']), $q['type'], (string)$points, (string)$ordre, $idQuestionnaire,
                ]);

                if ($q['type'] !== 'texte_libre') {
                    $firstCorrect = false;
                    foreach ($q['options'] as $o) {
                        $lib = trim($o['libelle'] ?? '');
                        if ($lib === '') continue;

                        $correcte = !empty($o['correcte']);
                        // choix unique : une seule bonne réponse
                        if ($q['type'] === 'choix_unique' && $correcte) {
                            if ($firstCorrect) $correcte = false;
                            $firstCorrect = true;
                        }

                        $idOption = newId();
                        $insOption->execute([$idOption, $lib, $correcte ? '1' : '0']);
                        $insPropose->execute([$idQuestion, $idOption]);
                    }
                }
                $ordre++;
            }

            $pdo->commit();
            $succes = [
                'titre' => $titre,
                'lien'  => 'repondre.php?token=' . $jeton, // à adapter à votre page de réponse
            ];
        } catch (Throwable $e) {
            $pdo->rollBack();
            $erreurs[] = 'Erreur lors de l’enregistrement : ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Créer un questionnaire</title>
<style>
  body{font-family:system-ui,sans-serif;background:#f4f5f7;margin:0;padding:24px;color:#222}
  .container{max-width:820px;margin:auto}
  h1{margin-top:0}
  .card{background:#fff;border-radius:10px;padding:20px;margin-bottom:16px;box-shadow:0 1px 3px rgba(0,0,0,.1)}
  label{display:block;font-weight:600;margin:10px 0 4px}
  input[type=text],input[type=number],select{width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;box-sizing:border-box}
  .row{display:flex;gap:12px}.row>div{flex:1}
  .option{display:flex;gap:8px;align-items:center;margin-top:8px}
  .option input[type=text]{flex:1}
  .option label{margin:0;font-weight:400;white-space:nowrap}
  button{padding:8px 14px;border:0;border-radius:6px;cursor:pointer;background:#2563eb;color:#fff}
  button.sec{background:#e5e7eb;color:#222}
  button.del{background:#dc2626}
  .erreur{background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:6px;margin-bottom:12px}
  .ok{background:#dcfce7;color:#166534;padding:12px 14px;border-radius:6px;margin-bottom:12px}
  .qhead{display:flex;justify-content:space-between;align-items:center}
</style>
</head>
<body>
<div class="container">
  <h1>Créer un questionnaire</h1>

  <?php foreach ($erreurs as $e): ?>
    <div class="erreur"><?= h($e) ?></div>
  <?php endforeach; ?>

  <?php if ($succes): ?>
    <div class="ok">
      Questionnaire « <?= h($succes['titre']) ?> » créé.<br>
      Lien de partage : <code><?= h($succes['lien']) ?></code>
    </div>
  <?php endif; ?>

  <form method="post" id="form">
    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">

    <div class="card">
      <label for="titre">Titre du questionnaire</label>
      <input type="text" id="titre" name="titre" maxlength="50" required
             value="<?= h($_POST['titre'] ?? '') ?>">
      <label for="statut">Statut</label>
      <select id="statut" name="statut">
        <option value="brouillon">Brouillon</option>
        <option value="publie">Publié</option>
      </select>
    </div>

    <div id="questions"></div>

    <p>
      <button type="button" class="sec" onclick="addQuestion()">+ Ajouter une question</button>
      <button type="submit">Enregistrer le questionnaire</button>
    </p>
  </form>
</div>

<script>
let qCount = 0;
const container = document.getElementById('questions');

function addQuestion() {
  const qi = qCount++;
  const div = document.createElement('div');
  div.className = 'card';
  div.dataset.qi = qi;
  div.innerHTML = `
    <div class="qhead">
      <strong class="qtitle"></strong>
      <button type="button" class="del" onclick="this.closest('.card').remove(); renumber();">Supprimer</button>
    </div>
    <label>Énoncé</label>
    <input type="text" name="questions[${qi}][enonce]" maxlength="50" required>
    <div class="row">
      <div>
        <label>Type</label>
        <select name="questions[${qi}][type]" onchange="toggleType(this)">
          <option value="choix_unique">Choix unique</option>
          <option value="choix_multiple">Choix multiple</option>
          <option value="texte_libre">Texte libre</option>
        </select>
      </div>
      <div>
        <label>Points</label>
        <input type="number" name="questions[${qi}][points]" value="1" min="0">
      </div>
    </div>
    <div class="options-zone">
      <label>Options (cochez les bonnes réponses)</label>
      <div class="options"></div>
      <button type="button" class="sec" style="margin-top:8px" onclick="addOption(this.closest('.card'))">+ Option</button>
    </div>`;
  container.appendChild(div);
  addOption(div); addOption(div);
  renumber();
}

function addOption(card) {
  const qi = card.dataset.qi;
  const opts = card.querySelector('.options');
  const oi = opts.children.length ? Number(opts.lastElementChild.dataset.oi) + 1 : 0;
  const d = document.createElement('div');
  d.className = 'option';
  d.dataset.oi = oi;
  d.innerHTML = `
    <input type="text" name="questions[${qi}][options][${oi}][libelle]" maxlength="50" placeholder="Libellé de l'option">
    <label><input type="checkbox" name="questions[${qi}][options][${oi}][correcte]" value="1"> Correcte</label>
    <button type="button" class="del" onclick="this.parentElement.remove()">×</button>`;
  opts.appendChild(d);
}

function toggleType(select) {
  const zone = select.closest('.card').querySelector('.options-zone');
  zone.style.display = select.value === 'texte_libre' ? 'none' : 'block';
}

function renumber() {
  container.querySelectorAll('.card').forEach((c, i) => {
    c.querySelector('.qtitle').textContent = 'Question ' + (i + 1);
  });
}

addQuestion();
</script>
</body>
</html>
