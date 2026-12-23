<?php
// À lancer uniquement en CLI une fois par jour. Ne supprime aucun mot.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require_once __DIR__ . '/app/bootstrap.php';
try {
    $pdo = db($config);
    $n = $pdo->exec("UPDATE dictionnaire_mots SET email_contributeur = NULL
        WHERE email_contributeur IS NOT NULL AND (
            created_at <= DATE_SUB(NOW(), INTERVAL 2 YEAR)
            OR (decision_editoriale IN ('valide','refuse') AND decision_at <= DATE_SUB(NOW(), INTERVAL 3 MONTH))
            OR (decision_editoriale IS NULL AND statut = 'finalise' AND updated_at <= DATE_SUB(NOW(), INTERVAL 3 MONTH))
        )");
    if ($n === false) throw new RuntimeException('Purge non exécutée.');
    echo "Adresses supprimées : " . $n . PHP_EOL;
} catch (Throwable $e) {
    error_log('purge_emails : ' . $e->getMessage());
    exit(1);
}
