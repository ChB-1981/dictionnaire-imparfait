<?php
require_once __DIR__ . '/app/bootstrap.php';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Licence et réutilisation : Dictionnaire imparfait</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <style>
        .page-header{padding:2.5rem 0 1.75rem;border-bottom:2px solid var(--encre);margin-bottom:2.5rem;display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem}
        .page-titre{font-size:1.75rem;font-weight:normal;letter-spacing:.04em;margin:0 0 .2rem}.page-titre-imparfait{font-style:italic;color:var(--brun)}.page-sous-titre{font-style:italic;color:var(--brun-clair);font-size:var(--taille-sm);margin:0}
        .legal-corps{max-width:680px;line-height:1.85;color:var(--encre-doux)}.legal-corps h2{font-size:1rem;font-weight:600;color:var(--encre);margin:2.5rem 0 .75rem;padding-top:1.5rem;border-top:1px solid var(--bordure)}.legal-corps h2:first-of-type{border-top:0;padding-top:0;margin-top:0}.legal-corps a{color:var(--brun)}.legal-note{background:var(--fond-doux);border-left:3px solid var(--bordure-2);padding:.9rem 1.1rem;border-radius:0 var(--rayon) var(--rayon) 0;font-size:var(--taille-sm)}
    </style>
</head>
<body><div class="container">
<header class="page-header"><div><h1 class="page-titre">Dictionnaire <span class="page-titre-imparfait">imparfait</span></h1><p class="page-sous-titre">Licence et réutilisation.</p></div><?php $navPage='autre'; include __DIR__.'/nav.php'; ?></header>
<main class="legal-corps">
    <h2>Contenus du dictionnaire</h2>
    <p>Les notices publiées et les autres contenus constituant le corpus du Dictionnaire imparfait sont mis à disposition sous <a href="https://www.etalab.gouv.fr/licence-ouverte-open-licence/" target="_blank" rel="noopener">Licence Ouverte 2.0</a>.</p>
    <p>Ils peuvent être reproduits, adaptés, transformés, redistribués et exploités, y compris à des fins commerciales, sous réserve d'en indiquer la source et la date de dernière mise à jour.</p>
    <p class="legal-note"><strong>Attribution conseillée :</strong><br>Dictionnaire imparfait — contenu consulté le [date] — <?= h((isset($_SERVER['HTTP_HOST']) ? 'https://'.$_SERVER['HTTP_HOST'] : 'adresse du site')) ?>.</p>
    <h2>Propositions soumises</h2>
    <p>Une proposition en cours d'examen ne constitue pas encore une notice publiée du dictionnaire. En la soumettant, la personne autorise son examen et son adaptation par le comité de lecture puis, si elle est retenue, sa publication sans attribution individuelle sous la bannière du Dictionnaire imparfait et sa diffusion sous Licence Ouverte 2.0.</p>
    <h2>Code source</h2>
    <p>Le code source du projet est distribué sous licence MIT. Le texte complet de cette licence figure dans le fichier <a href="https://github.com/ChB-1981/dictionnaire-imparfait/blob/main/LICENSE" target="_blank" rel="noopener">LICENSE du dépôt GitHub</a>.</p>
    <h2>Éléments extérieurs</h2>
    <p>Les marques, logos, contenus cités et éventuels éléments provenant de sources tierces restent soumis à leurs propres droits et licences. La Licence Ouverte 2.0 ne s'applique qu'aux contenus pour lesquels le Dictionnaire imparfait dispose des droits nécessaires.</p>
</main>
<?php include __DIR__.'/footer.php'; ?>
</div></body></html>
