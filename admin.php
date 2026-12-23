<?php
require_once __DIR__ . '/app/bootstrap.php';

// ── Protection par mot de passe ──
$motDePasse = $config['admin']['password'] ?? 'changez-moi';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_password'])) {
    if ($_POST['admin_password'] === $motDePasse) {
        session_regenerate_id(true);
        $_SESSION['admin_ok'] = true;
    } else {
        $erreurLogin = true;
    }
}

if (empty($_SESSION['admin_ok'])) {
    ?>
    <!doctype html>
    <html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>Administration : Dictionnaire imparfait</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <div class="container" style="max-width:400px;margin:4rem auto">
        <h1 style="font-size:1.5rem;font-weight:normal;margin:0 0 2rem">Administration</h1>
        <?php if (!empty($erreurLogin)): ?>
            <p style="color:#9b1c1c;font-size:var(--taille-sm);margin:0 0 1rem">Mot de passe incorrect.</p>
        <?php endif; ?>
        <form method="post">
            <label>Mot de passe</label>
            <input type="password" name="admin_password" required autofocus>
            <button type="submit" class="btn" style="margin-top:1rem">Accéder</button>
        </form>
    </div>
    </body>
    </html>
    <?php
    exit;
}

$pdo = db($config);
if (empty($_SESSION['admin_csrf'])) $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
$adminCsrf = $_SESSION['admin_csrf'];
$labels = ['a_statuer' => 'À statuer', 'en_attente' => 'En attente',
           'valide' => 'Validés', 'refuse' => 'Refusés', 'brouillon' => 'Brouillons'];
$vue = $_GET['vue'] ?? 'a_statuer';
if (!is_string($vue) || !isset($labels[$vue])) $vue = 'a_statuer';
$message = $_SESSION['admin_flash'] ?? '';
unset($_SESSION['admin_flash']);

function decisionActuelle(array $mot): string {
    if (!empty($mot['decision_editoriale'])) return $mot['decision_editoriale'];
    if ($mot['statut'] === 'finalise') return 'valide';
    if ($mot['statut'] === 'en_attente') return 'a_statuer';
    return 'brouillon';
}

function modelesNotification(string $mot): array {
    $fin = "\n\nMerci d'avoir pris le temps de contribuer à cette aventure.\n\nLe Dictionnaire imparfait\nhttps://dictionnaireimparfait.fr";
    return [
        'valide' => [
            'sujet' => 'Votre mot a rejoint le Dictionnaire imparfait',
            'corps' => "Bonjour,\n\nVotre proposition « $mot » a été retenue et rejoint le Dictionnaire imparfait.\n\nVous pouvez retrouver le mot dans le dictionnaire : https://dictionnaireimparfait.fr/dictionnaire.php" . $fin,
        ],
        'en_attente' => [
            'sujet' => 'Votre proposition est conservée pour une prochaine lecture',
            'corps' => "Bonjour,\n\nNous avons examiné votre proposition « $mot ». Nous souhaitons la conserver pour y revenir lors d'une prochaine lecture. Elle n'est pas publiée à ce stade." . $fin,
        ],
        'refuse' => [
            'sujet' => 'Au sujet de votre proposition au Dictionnaire imparfait',
            'corps' => "Bonjour,\n\nAprès relecture, nous avons décidé de ne pas retenir votre proposition « $mot » à ce stade. Cette décision porte sur sa place dans le dictionnaire, et non sur la valeur de votre démarche. Vous pouvez naturellement nous soumettre d'autres mots." . $fin,
        ],
    ];
}

function envoyerNotification(string $email, string $sujet, string $corps): bool {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return false;
    $sujet = str_replace(["\r", "\n"], ' ', $sujet);
    if (function_exists('mb_encode_mimeheader')) $sujet = mb_encode_mimeheader($sujet, 'UTF-8');
    return mail($email, $sujet, $corps, "From: noreply@dictionnaireimparfait.fr\r\nContent-Type: text/plain; charset=UTF-8\r\n");
}

// ── Actions ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['admin_password'])) {
    if (!is_string($_POST['admin_csrf'] ?? null) || !hash_equals($adminCsrf, $_POST['admin_csrf'])) {
        http_response_code(403);
        die('Session expirée. Rechargez la page avant de continuer.');
    }

    // Ajouter une ressource
    if (!empty($_POST['ajouter_ressource'])) {
        $titre    = trim($_POST['res_titre']    ?? '');
        $resume   = trim($_POST['res_resume']   ?? '');
        $url      = trim($_POST['res_url']      ?? '');
        $image    = trim($_POST['res_image']    ?? '');
        $source   = trim($_POST['res_source']   ?? '');
        $date     = trim($_POST['res_date']    ?? '') ?: null;
        $ordre    = (int) ($_POST['res_ordre']   ?? 0);
        if ($titre && $resume && $url) {
            $pdo->prepare("
                INSERT INTO dictionnaire_ressources (titre, resume, url, image_url, source, date_publication, ordre)
                VALUES (:titre, :resume, :url, :image, :source, :date, :ordre)
            ")->execute([
                ':titre'  => $titre,
                ':resume' => $resume,
                ':url'    => $url,
                ':image'  => $image ?: null,
                ':source' => $source ?: null,
                ':date'   => $date,
                ':ordre'  => $ordre,
            ]);
            $message = "Ressource ajoutée.";
        }
    }

    // Modifier une ressource
    if (!empty($_POST['modifier_ressource']) && !empty($_POST['res_id'])) {
        $rid    = (int) $_POST['res_id'];
        $titre  = trim($_POST['res_titre']  ?? '');
        $resume = trim($_POST['res_resume'] ?? '');
        $url    = trim($_POST['res_url']    ?? '');
        $image  = trim($_POST['res_image']  ?? '');
        $source = trim($_POST['res_source'] ?? '');
        $date   = trim($_POST['res_date']  ?? '') ?: null;
        $ordre  = (int) ($_POST['res_ordre'] ?? 0);
        if ($titre && $resume && $url) {
            $pdo->prepare("
                UPDATE dictionnaire_ressources
                SET titre = :titre, resume = :resume, url = :url,
                    image_url = :image, source = :source, date_publication = :date,
                    ordre = :ordre
                WHERE id = :id
            ")->execute([
                ':titre'  => $titre,
                ':resume' => $resume,
                ':url'    => $url,
                ':image'  => $image ?: null,
                ':source' => $source ?: null,
                ':date'   => $date,
                ':ordre'  => $ordre,
                ':id'     => $rid,
            ]);
            $message = "Ressource mise à jour.";
        }
    }

    // Supprimer une ressource
    if (!empty($_POST['supprimer_ressource']) && !empty($_POST['res_id'])) {
        $pdo->prepare("DELETE FROM dictionnaire_ressources WHERE id = :id")
            ->execute([':id' => (int)$_POST['res_id']]);
        $message = "Ressource supprimée.";
    }


    // Décision éditoriale ; les propositions ne sont jamais supprimées.
    if (!empty($_POST['statuer'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $decision = $_POST['decision'] ?? '';
        if (!$id || !in_array($decision, ['valide','en_attente','refuse','a_statuer'], true)) {
            http_response_code(400);
            die('Décision invalide.');
        }
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('SELECT * FROM dictionnaire_mots WHERE id = :id FOR UPDATE');
            $stmt->execute([':id' => $id]);
            $mot = $stmt->fetch();
            if (!$mot || !in_array($mot['statut'], ['en_attente','finalise'], true)) {
                throw new RuntimeException('Proposition non soumise.');
            }
            $ancienneDecision = decisionActuelle($mot);
            if ($ancienneDecision !== $decision) {
                // Seuls les validés sont publiés. Le statut historique en_attente
                // protège les autres propositions de la modification publique.
                $statut = $decision === 'valide' ? 'finalise' : 'en_attente';
                $pdo->prepare("UPDATE dictionnaire_mots SET statut = :statut,
                    decision_editoriale = :decision, decision_at = NOW(), updated_at = NOW()
                    WHERE id = :id")->execute([
                        ':statut' => $statut, ':decision' => $decision, ':id' => $id,
                    ]);
                $message = 'Décision enregistrée : ' . $labels[$decision] . '.';
            } else {
                $message = 'Décision inchangée.';
            }
            $pdo->commit();

            // Notification indépendante de l'enregistrement, sur demande explicite.
            if (!empty($_POST['notifier']) && $decision !== 'a_statuer') {
                $email = $mot['email_contributeur'] ?? '';
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $message .= ' Aucun email disponible : notification non envoyée.';
                } else {
                    $modele = modelesNotification($mot['mot_original'])[$decision];
                    $sujet = trim((string) ($_POST['mail_sujet'] ?? '')) ?: $modele['sujet'];
                    $corps = trim((string) ($_POST['mail_corps'] ?? '')) ?: $modele['corps'];
                    try {
                        $envoye = envoyerNotification($email, $sujet, $corps);
                    } catch (Throwable $e) {
                        $envoye = false;
                    }
                    $message .= $envoye
                        ? ' Notification acceptée par le service de messagerie.'
                        : ' Échec de la notification ; adresse conservée pour réessayer.';
                }
            } elseif ($ancienneDecision !== $decision) {
                $message .= ' Aucune notification envoyée.';
            }
            $vue = $decision;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log('admin décision : ' . $e->getMessage());
            $message = 'Impossible d’enregistrer la décision. Vérifiez la proposition et la migration SQL.';
        }
    }

    if ($message !== '') $_SESSION['admin_flash'] = $message;
    header('Location: admin.php?vue=' . rawurlencode($vue));
    exit;
}

// ── Liste éditoriale ──
$expressionDecision = "CASE WHEN statut = 'brouillon' THEN 'brouillon'
    WHEN decision_editoriale IS NOT NULL THEN decision_editoriale
    WHEN statut = 'finalise' THEN 'valide'
    WHEN statut = 'en_attente' THEN 'a_statuer' ELSE 'brouillon' END";
try {
    // Nettoyage lors des visites admin ; la tâche quotidienne reproduit cette requête.
    $pdo->exec("UPDATE dictionnaire_mots SET email_contributeur = NULL
        WHERE email_contributeur IS NOT NULL AND (
            created_at <= DATE_SUB(NOW(), INTERVAL 2 YEAR)
            OR (decision_editoriale IN ('valide','refuse') AND decision_at <= DATE_SUB(NOW(), INTERVAL 3 MONTH))
            OR (decision_editoriale IS NULL AND statut = 'finalise' AND updated_at <= DATE_SUB(NOW(), INTERVAL 3 MONTH))
        )");
    $comptes = $pdo->query("SELECT $expressionDecision AS decision, COUNT(*) AS n
        FROM dictionnaire_mots GROUP BY decision")->fetchAll(PDO::FETCH_KEY_PAIR);
    $stmt = $pdo->prepare("SELECT * FROM dictionnaire_mots WHERE ($expressionDecision) = :vue
        ORDER BY " . ($vue === 'a_statuer' ? 'created_at ASC' : 'updated_at DESC'));
    $stmt->execute([':vue' => $vue]);
    $mots = $stmt->fetchAll();
} catch (Throwable $e) {
    error_log('admin liste : ' . $e->getMessage());
    http_response_code(500);
    die('Installation incomplète : vérifiez que la migration SQL a été exécutée.');
}

// ── Récupérer les ressources ──
$ressources = $pdo->query("SELECT * FROM dictionnaire_ressources ORDER BY ordre DESC, created_at DESC")->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Administration : Dictionnaire imparfait</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-header {
            padding: 2rem 0 1.5rem;
            border-bottom: 2px solid var(--encre);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .admin-titre { font-size: 1.5rem; font-weight: normal; margin: 0; }
        .admin-tabs {display:flex;flex-wrap:wrap;gap:.45rem;margin-bottom:1.75rem}
        .admin-tab {display:inline-flex;gap:.5rem;align-items:center;padding:.5rem .75rem;border:1px solid var(--bordure);border-radius:var(--rayon);color:var(--encre);text-decoration:none;font-size:var(--taille-sm)}
        .admin-tab span {color:var(--brun-clair);font-size:var(--taille-xs)}
        .admin-tab.actif {border-color:var(--encre);background:var(--fond-doux);font-weight:bold}
        .mot-definition {line-height:1.6;margin:.85rem 0}
        .mot-details {font-size:var(--taille-sm);margin:1rem 0}
        .mot-details summary,.notification-details summary {cursor:pointer;color:var(--brun)}
        .mot-details dl {margin:.75rem 0}
        .mot-details dt {font-weight:bold;margin:.6rem 0 .2rem}
        .mot-details dd {margin:0;line-height:1.6}
        .decision-form select {margin:0;max-width:380px}
        .notification-bloc {padding:.8rem;border:1px solid var(--bordure);border-radius:var(--rayon)}
        .notification-check {display:flex;align-items:center;gap:.5rem;cursor:pointer}
        .notification-details {margin:.6rem 0}
        .notification-details label {display:block;margin:.8rem 0}
        .notification-details textarea {min-height:180px}
        .mot-card-header {flex-wrap:wrap}
        @media(max-width:600px){.admin-header{align-items:flex-start;gap:.6rem;flex-direction:column}.mot-card{padding:1rem}.admin-tabs{gap:.4rem}}
        .mot-card {
            border: 1px solid var(--bordure);
            border-radius: var(--rayon-lg);
            padding: 1.5rem;
            margin-bottom: 1.25rem;
            background: var(--fond-carte);
        }
        .mot-card-header {
            display: flex;
            align-items: baseline;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }
        .mot-nom { font-size: 1.15rem; font-weight: bold; }
        .mot-type { font-style: italic; color: var(--brun); font-size: var(--taille-sm); }
        .mot-score {
            font-size: var(--taille-xs);
            padding: .15rem .55rem;
            border-radius: 999px;
            font-weight: 600;
            background: var(--fond-tag);
            color: var(--brun);
        }
        .mot-email {
            font-size: var(--taille-xs);
            color: var(--brun-clair);
            font-style: italic;
            margin: 0.25rem 0 0;
        }
        .mot-actions {
            margin-top: 1.25rem;
            padding-top: 1rem;
            border-top: 1px solid var(--fond-tag);
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        .mot-actions textarea {
            width: 100%;
            box-sizing: border-box;
            min-height: 64px;
            font-size: var(--taille-xs);
            font-family: Georgia, serif;
            color: var(--encre-doux);
            resize: vertical;
            margin: 0;
        }
        .mot-actions-boutons { display: flex; gap: 0.6rem; }
        .btn-publier {
            all: unset; box-sizing: border-box; cursor: pointer;
            font-family: Georgia, serif; font-size: var(--taille-xs);
            padding: 0.35rem 1.1rem; border-radius: 999px;
            border: 1px solid #1d6b35; background: #eef7ee; color: #1d6b35;
            transition: background 0.12s;
        }
        .btn-publier:hover { background: #d4edda; }
        .btn-refuser {
            all: unset; box-sizing: border-box; cursor: pointer;
            font-family: Georgia, serif; font-size: var(--taille-xs);
            padding: 0.35rem 1.1rem; border-radius: 999px;
            border: 1px solid #9b1c1c; background: #fdecec; color: #9b1c1c;
            transition: background 0.12s;
        }
        .btn-refuser:hover { background: #f8d0d0; }
        .vide {
            padding: 3rem 0;
            text-align: center;
            color: var(--brun-clair);
            font-style: italic;
        }
        .message-ok {
            padding: .75rem 1rem;
            background: #eef7ee;
            border: 1px solid #c3e0c3;
            border-radius: var(--rayon);
            color: #1d6b35;
            font-size: var(--taille-sm);
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
<div class="container">

<div class="admin-header">
    <h1 class="admin-titre">Modération des mots</h1>
    <a href="dictionnaire.php" class="btn secondary">Voir le dictionnaire</a>
</div>

<?php if (!empty($message)): ?>
    <p class="message-ok" role="status"><?= h($message) ?></p>
<?php endif; ?>

<nav class="admin-tabs" aria-label="Statuts des propositions">
    <?php foreach ($labels as $cle => $libelle): ?>
        <a href="admin.php?vue=<?= h($cle) ?>" class="admin-tab <?= $vue === $cle ? 'actif' : '' ?>"
            <?= $vue === $cle ? 'aria-current="page"' : '' ?>>
            <?= h($libelle) ?> <span><?= (int) ($comptes[$cle] ?? 0) ?></span>
        </a>
    <?php endforeach; ?>
</nav>
<?php if ($vue === 'brouillon'): ?>
    <p class="mot-email">Propositions non transmises et éventuels anciens refus classés en brouillon. Ces mots ne sont pas publiés. Les anciens refus ne peuvent pas toujours être identifiés avec certitude.</p>
<?php endif; ?>
<?php if (empty($mots)): ?>
    <div class="vide">Aucun mot dans cette catégorie.</div>
<?php else: ?>
    <?php foreach ($mots as $mot): ?>
        <?php $decision = decisionActuelle($mot); $modeles = modelesNotification($mot['mot_original']);
              $aEmail = filter_var($mot['email_contributeur'] ?? '', FILTER_VALIDATE_EMAIL); ?>
        <article class="mot-card">
            <div class="mot-card-header">
                <span class="mot-nom"><?= h($mot['mot_original']) ?></span>
                <span class="mot-type"><?= h($mot['type_original']) ?></span>
                <?php if ($mot['score_total'] !== null && !empty($mot['suggestions_ia'])): ?>
                    <span class="mot-score"><?= h($mot['score_total']) ?>/20</span>
                    <a href="analyse.php?id=<?= h($mot['id']) ?>&amp;admin=1" class="btn secondary" style="font-size:var(--taille-xs);padding:.2rem .6rem">Voir l'analyse</a>
                <?php else: ?>
                    <span class="mot-score">Sans analyse IA</span>
                <?php endif; ?>
            </div>
            <p class="mot-email">Reçu le <?= h($mot['created_at'] ?? '') ?></p>
            <?php if (!empty($mot['definition_1_originale'])): ?>
                <p class="mot-definition"><?= h($mot['definition_1_originale']) ?></p>
            <?php endif; ?>
            <details class="mot-details">
                <summary>Lire la proposition complète</summary>
                <dl>
                    <?php foreach (['genre_mot'=>'Genre','type_entree'=>'Nature du mot','etymologie_originale'=>'Étymologie',
                        'registre_definition_1'=>'Registre','definition_2_originale'=>'Autre définition','exemple_original'=>'Exemple'] as $champ=>$titre): ?>
                        <?php if (!empty($mot[$champ])): ?>
                            <dt><?= h($titre) ?></dt><dd><?= nl2br(h($mot[$champ])) ?></dd>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php $registresMot = get_word_register_names($pdo, (int) $mot['id']); ?>
                    <?php if ($registresMot): ?><dt>Registres d'expérience</dt><dd><?= h(implode(', ', $registresMot)) ?></dd><?php endif; ?>
                    <?php if (!empty($mot['motif_refus'])): ?><dt>Ancien motif de refus</dt><dd><?= nl2br(h($mot['motif_refus'])) ?></dd><?php endif; ?>
                </dl>
            </details>
            <?php if ($aEmail): ?>
                <p class="mot-email">Adresse de notification : <?= h($aEmail) ?></p>
            <?php else: ?>
                <p class="mot-email">Pas de notification possible (aucune adresse disponible).</p>
            <?php endif; ?>

            <?php if ($vue !== 'brouillon'): ?>
            <form method="post" class="mot-actions decision-form" data-modeles="<?= h(json_encode($modeles, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)) ?>">
                <input type="hidden" name="admin_csrf" value="<?= h($adminCsrf) ?>">
                <input type="hidden" name="id" value="<?= h($mot['id']) ?>">
                <label for="decision-<?= h($mot['id']) ?>">Décision éditoriale</label>
                <select id="decision-<?= h($mot['id']) ?>" name="decision" class="decision-choice" required>
                    <option value="" <?= $decision === 'a_statuer' ? 'selected' : '' ?> disabled>Choisir une décision…</option>
                    <option value="valide" <?= $decision === 'valide' ? 'selected' : '' ?>>Valider et publier</option>
                    <option value="en_attente" <?= $decision === 'en_attente' ? 'selected' : '' ?>>Conserver en attente</option>
                    <option value="refuse" <?= $decision === 'refuse' ? 'selected' : '' ?>>Refuser (sans supprimer)</option>
                    <?php if ($decision !== 'a_statuer'): ?><option value="a_statuer">Remettre à statuer</option><?php endif; ?>
                </select>
                <?php if ($aEmail): ?>
                    <div class="notification-bloc">
                        <label class="notification-check"><input type="checkbox" name="notifier" value="1"> Envoyer un email au contributeur</label>
                        <details class="notification-details">
                            <summary>Consulter ou personnaliser le message</summary>
                            <label>Objet<input class="mail-sujet" name="mail_sujet" type="text" maxlength="250"></label>
                            <label>Message<textarea name="mail_corps" class="mail-corps" rows="8"></textarea></label>
                        </details>
                        <p class="mot-email">La décision peut être enregistrée sans email. Cochez la case pour notifier.</p>
                    </div>
                <?php endif; ?>
                <div><button name="statuer" value="1" type="submit" class="btn">Enregistrer la décision</button></div>
            </form>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
<script>
document.querySelectorAll('.decision-form').forEach(function(form) {
    var choix=form.querySelector('.decision-choice'), check=form.querySelector('[name="notifier"]');
    var panel=form.querySelector('.notification-details'), sujet=form.querySelector('.mail-sujet'), corps=form.querySelector('.mail-corps');
    if (!check) return;
    var templates=JSON.parse(form.dataset.modeles);
    function remplir() {
        var modele=templates[choix.value];
        check.disabled=!modele;
        if (!modele) check.checked=false;
        sujet.value=modele ? modele.sujet : '';
        corps.value=modele ? modele.corps : '';
        panel.hidden=!modele;
    }
    choix.addEventListener('change', remplir);
    check.addEventListener('change', function(){ if(check.checked) panel.open=true; });
    remplir();
});
</script>

<!-- ══ SECTION RESSOURCES ══ -->
<div style="margin-top:3rem;padding-top:2rem;border-top:2px solid var(--encre)">
    <h2 style="font-size:1.25rem;font-weight:normal;margin:0 0 1.5rem">Ressources</h2>

    <!-- Formulaire d'ajout -->
    <div style="background:var(--fond-doux);border:1px solid var(--bordure);border-radius:var(--rayon-lg);padding:1.5rem;margin-bottom:2rem">
        <p style="font-size:.68rem;text-transform:uppercase;letter-spacing:.08em;color:var(--brun-clair);margin:0 0 1rem">Ajouter une ressource</p>
        <form method="post" style="display:flex;flex-direction:column;gap:.75rem">
            <input type="hidden" name="admin_csrf" value="<?= h($adminCsrf) ?>">
            <input type="text" name="res_titre" placeholder="Titre de l'article *" required style="margin:0">
            <textarea name="res_resume" placeholder="Résumé (2-3 phrases) *" required style="min-height:80px;margin:0"></textarea>
            <input type="url" name="res_url" placeholder="URL de l'article *" required style="margin:0">
            <input type="text" name="res_source" placeholder="Source (ex. Le Monde, Baptiste Morizot…)" style="margin:0">
            <input type="date" name="res_date" style="margin:0;font-size:var(--taille-xs)" title="Date de publication de l'article">
            <input type="number" name="res_ordre" value="0" min="0" max="99" style="margin:0;font-size:var(--taille-xs);width:80px" title="Ordre d'affichage (0 = dernier, 1 = premier)">
            <input type="url" name="res_image" placeholder="URL d'une image de couverture (optionnel)" style="margin:0">
            <div>
                <button type="submit" name="ajouter_ressource" value="1" class="btn">Ajouter</button>
            </div>
        </form>
    </div>

    <!-- Liste des ressources existantes -->
    <?php if (empty($ressources)): ?>
        <p style="font-size:var(--taille-xs);color:var(--brun-clair);font-style:italic">Aucune ressource pour le moment.</p>
    <?php else: ?>
        <?php foreach ($ressources as $r): ?>
            <div style="border:1px solid var(--bordure);border-radius:var(--rayon-lg);padding:1.25rem;margin-bottom:1rem;background:var(--fond-carte)">
                <!-- En-tête avec titre et bouton supprimer -->
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;margin-bottom:1rem">
                    <div>
                        <?php if (!empty($r['source'])): ?>
                            <span style="font-size:var(--taille-xs);color:var(--brun-clair);text-transform:uppercase;letter-spacing:.06em"><?= h($r['source']) ?> · </span>
                        <?php endif; ?>
                        <strong style="font-size:var(--taille-sm)"><?= h($r['titre']) ?></strong>
                        <br>
                        <a href="<?= h($r['url']) ?>" target="_blank" rel="noopener"
                           style="font-size:var(--taille-xs);color:var(--brun)"><?= h($r['url']) ?></a>
                    </div>
                    <form method="post" style="margin:0;flex-shrink:0">
            <input type="hidden" name="admin_csrf" value="<?= h($adminCsrf) ?>">
                        <input type="hidden" name="res_id" value="<?= h($r['id']) ?>">
                        <button type="submit" name="supprimer_ressource" value="1"
                                class="btn-refuser" style="white-space:nowrap"
                                onclick="return confirm('Supprimer cette ressource ?')">Supprimer</button>
                    </form>
                </div>

                <!-- Formulaire de modification (dépliable) -->
                <details style="margin-top:.5rem">
                    <summary style="font-size:var(--taille-xs);color:var(--brun);cursor:pointer;list-style:none;display:inline-flex;align-items:center;gap:.3rem">
                        ✎ Modifier
                    </summary>
                    <form method="post" style="display:flex;flex-direction:column;gap:.6rem;margin-top:.75rem">
            <input type="hidden" name="admin_csrf" value="<?= h($adminCsrf) ?>">
                        <input type="hidden" name="res_id" value="<?= h($r['id']) ?>">
                        <input type="text" name="res_titre" value="<?= h($r['titre']) ?>" placeholder="Titre *" required style="margin:0;font-size:var(--taille-xs)">
                        <textarea name="res_resume" placeholder="Résumé *" required style="min-height:70px;margin:0;font-size:var(--taille-xs)"><?= h($r['resume']) ?></textarea>
                        <input type="url" name="res_url" value="<?= h($r['url']) ?>" placeholder="URL *" required style="margin:0;font-size:var(--taille-xs)">
                        <input type="text" name="res_source" value="<?= h($r['source'] ?? '') ?>" placeholder="Source" style="margin:0;font-size:var(--taille-xs)">
                        <input type="date" name="res_date" value="<?= h($r['date_publication'] ?? '') ?>" style="margin:0;font-size:var(--taille-xs)" title="Date de publication de l'article">
                        <input type="number" name="res_ordre" value="<?= (int)($r['ordre'] ?? 0) ?>" min="0" max="99" style="margin:0;font-size:var(--taille-xs);width:80px" title="Ordre d'affichage (0 = dernier, 1 = premier)">
                        <input type="url" name="res_image" value="<?= h($r['image_url'] ?? '') ?>" placeholder="URL image" style="margin:0;font-size:var(--taille-xs)">
                        <div>
                            <button type="submit" name="modifier_ressource" value="1" class="btn-publier">Enregistrer</button>
                        </div>
                    </form>
                </details>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</div>
</body>
</html>