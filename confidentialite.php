<?php
require_once __DIR__ . '/app/bootstrap.php';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Confidentialité : Dictionnaire imparfait</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <style>
        .page-header{padding:2.5rem 0 1.75rem;border-bottom:2px solid var(--encre);margin-bottom:2.5rem;display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem}
        .page-titre{font-size:1.75rem;font-weight:normal;letter-spacing:.04em;margin:0 0 .2rem}.page-titre-imparfait{font-style:italic;color:var(--brun)}.page-sous-titre{font-style:italic;color:var(--brun-clair);font-size:var(--taille-sm);margin:0}
        .page-identite{display:flex;align-items:center;gap:.75rem;min-width:0;max-width:100%}.page-embleme{display:block;width:50px;height:50px;object-fit:contain;flex:0 0 auto;transform:translateY(-4px)}.page-identite-texte{min-width:0}
        .legal-corps{max-width:680px;line-height:1.85;color:var(--encre-doux)}.legal-corps h2{font-size:1rem;font-weight:600;color:var(--encre);margin:2.5rem 0 .75rem;padding-top:1.5rem;border-top:1px solid var(--bordure)}.legal-corps h2:first-of-type{border-top:0;padding-top:0;margin-top:0}.legal-corps a{color:var(--brun)}.legal-corps ul{padding-left:1.25rem}.legal-corps li{margin-bottom:.4rem}
        @media(max-width:600px){.page-embleme{width:42px;height:42px}}
    </style>
</head>
<body><div class="container">
<header class="page-header"><div class="page-identite"><img src="Logo_DI.png" class="page-embleme" alt="" width="50" height="50"><div class="page-identite-texte"><h1 class="page-titre">Dictionnaire <span class="page-titre-imparfait">imparfait</span></h1><p class="page-sous-titre">Confidentialité et données personnelles.</p></div></div><?php $navPage='autre'; include __DIR__.'/nav.php'; ?></header>
<main class="legal-corps">
    <h2>Responsable du traitement</h2>
    <p>Le responsable du traitement des données personnelles est Charles-Henri Boisseau, initiateur et éditeur du Dictionnaire imparfait. Toute demande peut être adressée depuis la <a href="contact.php">page de contact</a>.</p>
    <h2>Adresse associée à une proposition</h2>
    <p>L'adresse électronique est facultative. Avec votre consentement, elle est utilisée uniquement pour vous informer du traitement de votre proposition et, si nécessaire, échanger avec vous pendant sa relecture. Elle n'est pas publiée et n'est accessible qu'au responsable du projet et aux membres habilités du comité de lecture.</p>
    <p>Elle est supprimée trois mois après la décision définitive concernant la proposition et, dans tous les cas, au plus tard deux ans après son envoi.</p>
    <h2>Formulaire de contact</h2>
    <p>Le nom, l'adresse électronique facultative et le contenu du message sont utilisés pour traiter votre demande et vous répondre. Ces informations sont conservées au maximum douze mois après le dernier échange.</p>
    <h2>Vos droits</h2>
    <p>Vous pouvez demander l'accès aux données vous concernant, leur rectification, leur effacement ou la limitation de leur traitement. Lorsque le traitement repose sur votre consentement, vous pouvez le retirer à tout moment. Vous pouvez exercer ces droits depuis la <a href="contact.php">page de contact</a> et introduire une réclamation auprès de la <a href="https://www.cnil.fr/" target="_blank" rel="noopener">CNIL</a>.</p>
    <p>La suppression de votre adresse électronique n'entraîne pas automatiquement le retrait d'une proposition ni, si elle a déjà été retenue et publiée, celui de la notice correspondante.</p>
    <h2>Intelligence artificielle</h2>
    <p>Si vous choisissez l'analyse facultative, le contenu lexical de votre proposition est transmis au service d'intelligence artificielle indiqué sur la page « À propos » afin d'en produire l'analyse. L'adresse électronique n'a pas vocation à être incluse dans cette transmission. Si vous choisissez la soumission directe, le contenu de votre proposition n'est pas transmis à ce service par le parcours de soumission.</p>
    <h2>Mise à jour</h2>
    <p>Dernière mise à jour : 23 décembre 2026.</p>
</main>
<?php include __DIR__.'/footer.php'; ?>
</div></body></html>
