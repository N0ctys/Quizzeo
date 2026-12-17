<?php
session_start();
require_once __DIR__ . '/db.php';

function h($texte): string { return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8'); }
function newId(): string { return bin2hex(random_bytes(16)); }

function recupererToken()
{
    return is_string($_GET['token'] ?? null) ? $_GET['token'] : '';
}

function exigerConnexion($token)
{
    if (empty($_SESSION['user_id'])) {
        $_SESSION['quizz_token'] = $token;
        header('Location: connexion.php');
        exit;
    }
    unset($_SESSION['quizz_token']);
}

function preparerCsrf()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
}

function trouverAccueil($role)
{
    $accueils = [
        'ecole' => 'index-ecole.php',
        'entreprise' => 'index-entreprise.php',
        'utilisateur' => 'index-user.php',
    ];
    return '../frontend/' . ($accueils[$role] ?? 'index-admin.php');
}

function trouverQuizz($pdo, $token)
{
    $requete = $pdo->prepare(
        'SELECT questionnaire.id, questionnaire.titre, questionnaire.statut,
                IFNULL(questionnaire.actif, 1) AS actif, utilisateur.Role AS role_createur
         FROM questionnaire
         JOIN utilisateur ON questionnaire.id_1 = utilisateur.id
         WHERE questionnaire.jeton_lien = ?'
    );
    $requete->execute([$token]);
    return $requete->fetch();
}

function trouverParticipation($pdo, $id_quizz, $user_id)
{
    $requete = $pdo->prepare('SELECT note FROM participation WHERE id_1 = ? AND id_2 = ?');
    $requete->execute([$id_quizz, $user_id]);
    return $requete->fetch();
}

function determinerBlocage($quizz, $participation, $role)
{
    $blocage = '';
    if (!$quizz) {
        $blocage = 'Ce lien ne correspond à aucun quizz.';
    } elseif (!$participation) {
        if (!$quizz['actif']) {
            $blocage = 'Ce quizz est désactivé.';
        } elseif ($quizz['statut'] === 'brouillon') {
            $blocage = "Ce quizz n'est pas encore lancé.";
        } elseif ($quizz['statut'] === 'termine') {
            $blocage = 'Ce quizz est terminé.';
        } elseif ($role !== 'utilisateur') {
            $blocage = 'Seuls les comptes utilisateur peuvent répondre à un quizz.';
        }
    }
    return $blocage;
}

function recupererQuestions($pdo, $id_quizz)
{
    $requete = $pdo->prepare(
        'SELECT id, enonce, type, points FROM question WHERE id_1 = ? ORDER BY ordre + 0'
    );
    $requete->execute([$id_quizz]);
    return $requete->fetchAll();
}

function recupererOptions($pdo, $id_quizz)
{
    $requete = $pdo->prepare(
        'SELECT propose.id AS id_question, option_reponse.id, option_reponse.libelle, option_reponse.est_correcte
         FROM propose
         JOIN option_reponse ON propose.id_1 = option_reponse.id
         JOIN question ON propose.id = question.id
         WHERE question.id_1 = ?
         ORDER BY option_reponse.libelle'
    );
    $requete->execute([$id_quizz]);
    return $requete->fetchAll(PDO::FETCH_GROUP);
}

function verifierCsrf()
{
    $erreur = '';
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        $erreur = 'Jeton de sécurité invalide, réessayez.';
    }
    return $erreur;
}

function traiterReponses($questions, $options, $recues, $erreur)
{
    $coches = [];
    $textes = [];
    $points_total = 0;
    $points_obtenus = 0;

    foreach ($questions as $i => $question) {
        $id = $question['id'];
        $recue = $recues[$id] ?? '';

        if ($question['type'] === 'texte_libre') {
            $textes[$id] = is_string($recue) ? mb_substr(trim($recue), 0, 50) : '';
            continue;
        }

        $liste = $options[$id] ?? [];
        $coches[$id] = array_values(array_intersect(
            array_column($liste, 'id'),
            array_filter((array) $recue, 'is_string')
        ));
        if ($question['type'] === 'choix_unique') {
            $coches[$id] = array_slice($coches[$id], 0, 1);
        }
        if (!$coches[$id] && $erreur === '') {
            $erreur = 'Il manque une réponse à la question ' . ($i + 1) . '.';
        }

        $bonnes = array_column(array_filter($liste, fn($option) => $option['est_correcte'] === '1'), 'id');
        if ($bonnes) {
            $points_total += (int) $question['points'];
            if ($coches[$id] === $bonnes) {
                $points_obtenus += (int) $question['points'];
            }
        }
    }

    return [
        'coches' => $coches,
        'textes' => $textes,
        'points_total' => $points_total,
        'points_obtenus' => $points_obtenus,
        'erreur' => $erreur,
    ];
}

function calculerNote($points_obtenus, $points_total)
{
    return $points_total > 0 ? (int) round($points_obtenus * 20 / $points_total) : 0;
}

function enregistrerParticipation($pdo, $quizz, $user_id, $note, $questions, $textes, $coches)
{
    $pdo->beginTransaction();

    $id_participation = newId();
    $pdo->prepare('INSERT INTO participation (id, date_, note, id_1, id_2) VALUES (?, CURDATE(), ?, ?, ?)')
        ->execute([$id_participation, $note, $quizz['id'], $user_id]);

    $ajout_reponse = $pdo->prepare('INSERT INTO reponse (id, texte_libre, id_1, id_2) VALUES (?, ?, ?, ?)');
    $ajout_choix = $pdo->prepare('INSERT INTO choisit (id, id_1) VALUES (?, ?)');

    foreach ($questions as $question) {
        $id_reponse = newId();
        $ajout_reponse->execute([
            $id_reponse, $textes[$question['id']] ?? null, $id_participation, $question['id'],
        ]);
        foreach ($coches[$question['id']] ?? [] as $id_option) {
            $ajout_choix->execute([$id_reponse, $id_option]);
        }
    }

    $pdo->commit();
}

/* ---------- Programme principal ---------- */

$token = recupererToken();
exigerConnexion($token);

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? '';

preparerCsrf();

$accueil = trouverAccueil($role);

$quizz = trouverQuizz($pdo, $token);

$participation = false;
if ($quizz) {
    $participation = trouverParticipation($pdo, $quizz['id'], $user_id);
}

$est_sondage = $quizz && $quizz['role_createur'] === 'entreprise';

$blocage = determinerBlocage($quizz, $participation, $role);

$peut_repondre = $blocage === '' && !$participation;
$erreur = '';
$questions = [];
$options = [];
$coches = [];
$textes = [];

if ($peut_repondre) {
    $questions = recupererQuestions($pdo, $quizz['id']);
    $options = recupererOptions($pdo, $quizz['id']);
}

if ($peut_repondre && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $recues = is_array($_POST['reponses'] ?? null) ? $_POST['reponses'] : [];

    $erreur = verifierCsrf();

    $resultat = traiterReponses($questions, $options, $recues, $erreur);
    $coches = $resultat['coches'];
    $textes = $resultat['textes'];
    $points_total = $resultat['points_total'];
    $points_obtenus = $resultat['points_obtenus'];
    $erreur = $resultat['erreur'];

    if ($erreur === '') {
        $note = calculerNote($points_obtenus, $points_total);

        try {
            enregistrerParticipation($pdo, $quizz, $user_id, $note, $questions, $textes, $coches);

            header('Location: repondre.php?token=' . urlencode($token));
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $erreur = "Erreur lors de l'enregistrement de vos réponses.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Répondre à un quizz QUIZZEO</title>
    <link rel="stylesheet" href="../frontend/style.css">
</head>
<body>
    <main class="container">
        <h1><?= h($quizz['titre'] ?? 'Quizz introuvable') ?></h1>

        <?php if ($blocage !== ''): ?>
            <p class="erreur"><?= h($blocage) ?></p>
            <p class="lien-inscription"><a href="<?= h($accueil) ?>">Retour à l'accueil</a></p>

        <?php elseif ($participation): ?>
            <p class="ok">
                Merci, vos réponses sont enregistrées.
                <?php if (!$est_sondage): ?>
                    Votre note : <?= h($participation['note']) ?> / 20
                <?php endif; ?>
            </p>
            <p class="lien-inscription"><a href="<?= h($accueil) ?>">Retour à l'accueil</a></p>

        <?php else: ?>
            <?php if ($erreur !== ''): ?>
                <p class="erreur"><?= h($erreur) ?></p>
            <?php endif; ?>

            <form method="post" id="form">
                <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">

                <?php foreach ($questions as $i => $question): ?>
                    <?php $id = $question['id']; ?>
                    <div class="card" role="group" aria-labelledby="question-<?= $i ?>">
                        <div class="qhead">
                            <h2 class="qtitle" id="question-<?= $i ?>"><?= $i + 1 ?>. <?= h($question['enonce']) ?></h2>
                            <?php if (!$est_sondage && $question['type'] !== 'texte_libre'): ?>
                                <span class="badge"><?= (int) $question['points'] ?> pt<?= $question['points'] > 1 ? 's' : '' ?></span>
                            <?php endif; ?>
                        </div>

                        <?php if ($question['type'] === 'texte_libre'): ?>
                            <input
                                type="text"
                                name="reponses[<?= h($id) ?>]"
                                maxlength="50"
                                aria-labelledby="question-<?= $i ?>"
                                placeholder="Votre réponse (50 caractères maximum)"
                                value="<?= h($textes[$id] ?? '') ?>"
                            />
                        <?php else: ?>
                            <?php if ($question['type'] === 'choix_multiple'): ?>
                                <p class="vide">Plusieurs réponses possibles</p>
                            <?php endif; ?>
                            <?php foreach ($options[$id] ?? [] as $option): ?>
                                <label class="choix">
                                    <?php if ($question['type'] === 'choix_multiple'): ?>
                                        <input type="checkbox" name="reponses[<?= h($id) ?>][]" value="<?= h($option['id']) ?>"
                                            <?= in_array($option['id'], $coches[$id] ?? [], true) ? 'checked' : '' ?>>
                                    <?php else: ?>
                                        <input type="radio" name="reponses[<?= h($id) ?>]" value="<?= h($option['id']) ?>" required
                                            <?= in_array($option['id'], $coches[$id] ?? [], true) ? 'checked' : '' ?>>
                                    <?php endif; ?>
                                    <span><?= h($option['libelle']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <button type="submit">Envoyer mes réponses</button>
            </form>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../frontend/footer.php'; ?>
</body>
</html>
