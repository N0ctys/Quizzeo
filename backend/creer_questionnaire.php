<?php
session_start();

$dsn  = 'mysql:host=localhost;port=3306;dbname=bdd_form;charset=utf8mb4';
$user = 'root';
$pass = '';
$pdo  = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

if (empty($_SESSION['user_id'])) {
    http_response_code(403);
    exit('Vous devez être connecté pour créer un questionnaire.');
}
$userId = $_SESSION['user_id'];

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function newId(): string { return bin2hex(random_bytes(16)); }

$erreurs = [];
$page = '../frontend/' . (($_SESSION['role'] ?? '') === 'entreprise' ? 'index-entreprise.php' : 'index-ecole.php');

$idQuestionnaire = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$modification    = $idQuestionnaire !== '';
$titre           = '';
$statut          = 'brouillon';
$questions       = [];

if ($modification) {
    $requete = $pdo->prepare(
        "SELECT titre, jeton_lien FROM questionnaire WHERE id = ? AND id_1 = ? AND statut = 'brouillon'"
    );
    $requete->execute([$idQuestionnaire, $userId]);
    $brouillon = $requete->fetch();

    if (!$brouillon) {
        header('Location: ' . $page);
        exit;
    }

    $titre = $brouillon['titre'];
    $jeton = $brouillon['jeton_lien'];

    $requete = $pdo->prepare('SELECT id, enonce, type, points FROM question WHERE id_1 = ? ORDER BY ordre + 0');
    $requete->execute([$idQuestionnaire]);
    $questions = $requete->fetchAll();

    $requete = $pdo->prepare(
        'SELECT option_reponse.libelle, option_reponse.est_correcte AS correcte
         FROM propose
         JOIN option_reponse ON propose.id_1 = option_reponse.id
         WHERE propose.id = ?
         ORDER BY option_reponse.libelle'
    );
    foreach ($questions as $i => $q) {
        $requete->execute([$q['id']]);
        $questions[$i]['options'] = $requete->fetchAll();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $erreurs[] = 'Jeton de sécurité invalide.';
    }

    $titre     = trim($_POST['titre'] ?? '');
    $statut    = in_array($_POST['statut'] ?? '', ['brouillon', 'publie'], true) ? $_POST['statut'] : 'brouillon';
    $questions = is_array($_POST['questions'] ?? null) ? $_POST['questions'] : [];
    $questions = array_values(array_filter($questions, 'is_array'));

    if ($titre === '' || mb_strlen($titre) > 50) {
        $erreurs[] = 'Le titre est obligatoire (50 caractères maximum).';
    }
    if (count($questions) === 0) {
        $erreurs[] = 'Ajoutez au moins une question.';
    }

    $typesValides = ['choix_unique', 'choix_multiple', 'texte_libre'];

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

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();

            if ($modification) {
                $requete = $pdo->prepare(
                    "SELECT id FROM questionnaire WHERE id = ? AND id_1 = ? AND statut = 'brouillon' FOR UPDATE"
                );
                $requete->execute([$idQuestionnaire, $userId]);
                if (!$requete->fetch()) {
                    throw new RuntimeException('ce questionnaire est déjà lancé.');
                }

                $pdo->prepare('UPDATE questionnaire SET titre = ?, statut = ? WHERE id = ?')
                    ->execute([$titre, $statut, $idQuestionnaire]);

                $requete = $pdo->prepare(
                    'SELECT propose.id_1 FROM propose JOIN question ON propose.id = question.id WHERE question.id_1 = ?'
                );
                $requete->execute([$idQuestionnaire]);
                $anciennesOptions = $requete->fetchAll(PDO::FETCH_COLUMN);

                $pdo->prepare(
                    'DELETE propose FROM propose JOIN question ON propose.id = question.id WHERE question.id_1 = ?'
                )->execute([$idQuestionnaire]);

                $supOption = $pdo->prepare('DELETE FROM option_reponse WHERE id = ?');
                foreach ($anciennesOptions as $idOption) {
                    $supOption->execute([$idOption]);
                }

                $pdo->prepare('DELETE FROM question WHERE id_1 = ?')->execute([$idQuestionnaire]);
            } else {
                $idQuestionnaire = newId();
                $jeton           = bin2hex(random_bytes(16));

                $pdo->prepare(
                    'INSERT INTO questionnaire (id, titre, statut, actif, jeton_lien, date_creation, id_1)
                     VALUES (?, ?, ?, ?, ?, CURDATE(), ?)'
                )->execute([$idQuestionnaire, $titre, $statut, '1', $jeton, $userId]);
            }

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
            $_SESSION['quizz_cree'] = [
                'titre' => $titre,
                'statut' => $statut,
                'modifie' => $modification,
                'lien'  => 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/repondre.php?token=' . $jeton,
            ];
            header('Location: ' . $page);
            exit;
        } catch (Throwable $e) {
            $pdo->rollBack();
            $erreurs[] = 'Erreur lors de l’enregistrement : ' . $e->getMessage();
        }
    }
}

$questionsFormulaire = array_map(fn($q) => [
    'enonce' => $q['enonce'] ?? '',
    'type' => $q['type'] ?? 'choix_unique',
    'points' => $q['points'] ?? 1,
    'options' => array_map(fn($o) => [
        'libelle' => $o['libelle'] ?? '',
        'correcte' => !empty($o['correcte']),
    ], array_values($q['options'] ?? [])),
], $questions);
$titrePage = $modification ? 'Modifier le questionnaire' : 'Créer un questionnaire';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $titrePage ?></title>
<link rel="stylesheet" href="../frontend/style.css">
</head>
<body>
<div class="container">
  <h1><?= $titrePage ?></h1>

  <?php foreach ($erreurs as $e): ?>
    <div class="erreur"><?= h($e) ?></div>
  <?php endforeach; ?>

  <form method="post" id="form">
    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">

    <div class="card">
      <label for="titre">Titre du questionnaire</label>
      <input type="text" id="titre" name="titre" maxlength="50" required
             value="<?= h($titre) ?>">
      <label for="statut">Statut</label>
      <select id="statut" name="statut">
        <option value="brouillon">Brouillon</option>
        <option value="publie"<?= $statut === 'publie' ? ' selected' : '' ?>>Publié</option>
      </select>
    </div>

    <div id="questions"></div>

    <p>
      <button type="button" class="sec" onclick="addQuestion()">+ Ajouter une question</button>
      <button type="submit">Enregistrer le questionnaire</button>
    </p>
  </form>
</div>

<?php include __DIR__ . '/../frontend/footer.php'; ?>

<script>
const questionsInitiales = <?= json_encode($questionsFormulaire, JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
let qCount = 0;
const container = document.getElementById('questions');

function addQuestion(question = null) {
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
      <label class="options-titre"></label>
      <div class="options"></div>
      <button type="button" class="sec" style="margin-top:8px" onclick="addOption(this.closest('.card'))">+ Option</button>
    </div>`;
  container.appendChild(div);

  const type = div.querySelector('select');
  if (question) {
    div.querySelector('[name$="[enonce]"]').value = question.enonce;
    div.querySelector('[name$="[points]"]').value = question.points;
    type.value = question.type;
    question.options.forEach((option) => addOption(div, option));
  }
  while (div.querySelectorAll('.option').length < 2) addOption(div);
  toggleType(type);
  renumber();
}

function addOption(card, option = null) {
  const qi = card.dataset.qi;
  const opts = card.querySelector('.options');
  const oi = opts.children.length ? Number(opts.lastElementChild.dataset.oi) + 1 : 0;
  const d = document.createElement('div');
  d.className = 'option';
  d.dataset.oi = oi;
  d.innerHTML = `
    <input type="text" name="questions[${qi}][options][${oi}][libelle]" maxlength="50" placeholder="Libellé de l'option">
    <label><input type="checkbox" name="questions[${qi}][options][${oi}][correcte]" value="1" onchange="limiterCorrectes(this)"> Correcte</label>
    <button type="button" class="del" onclick="this.parentElement.remove()">×</button>`;
  opts.appendChild(d);
  if (option) {
    d.querySelector('input[type="text"]').value = option.libelle;
    d.querySelector('input[type="checkbox"]').checked = option.correcte;
  }
}

function limiterCorrectes(choisie) {
  const card = choisie.closest('.card');
  if (!choisie.checked || card.querySelector('select').value !== 'choix_unique') return;
  card.querySelectorAll('.option input[type="checkbox"]').forEach((c) => {
    c.checked = c === choisie;
  });
}

function toggleType(select) {
  const zone = select.closest('.card').querySelector('.options-zone');
  zone.style.display = select.value === 'texte_libre' ? 'none' : 'block';
  zone.querySelector('.options-titre').textContent = select.value === 'choix_unique'
    ? 'Options (cochez la bonne réponse)'
    : 'Options (cochez les bonnes réponses)';
  const cochee = zone.querySelector('input[type="checkbox"]:checked');
  if (cochee) limiterCorrectes(cochee);
}

function renumber() {
  container.querySelectorAll('.card').forEach((c, i) => {
    c.querySelector('.qtitle').textContent = 'Question ' + (i + 1);
  });
}

if (questionsInitiales.length) {
  questionsInitiales.forEach((question) => addQuestion(question));
} else {
  addQuestion();
}
</script>
</body>
</html>
