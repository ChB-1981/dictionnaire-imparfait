<?php
require_once __DIR__ . '/app/bootstrap.php';
$pdo    = db($config);
$nbMots = (int) $pdo->query("SELECT COUNT(*) FROM dictionnaire_mots WHERE statut = 'finalise'")->fetchColumn();
$objectifMots = 99;
$progressionMots = max(0, min($nbMots, $objectifMots));
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>À propos : Dictionnaire imparfait</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <style>
        .page-header {
            padding: 2.5rem 0 1.75rem;
            border-bottom: 2px solid var(--encre);
            margin-bottom: 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .page-identite {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 0;
            max-width: 100%;
        }
        .page-embleme {
            display: block;
            width: 50px;
            height: 50px;
            object-fit: contain;
            flex: 0 0 auto;
            transform: translateY(-4px);
        }
        .page-identite-texte { min-width: 0; }
        .page-titre { font-size: 1.75rem; font-weight: normal; letter-spacing: .04em; margin: 0 0 .2rem; }
        .page-titre-imparfait { font-style: italic; color: var(--brun); }
        .page-sous-titre { font-style: italic; color: var(--brun-clair); font-size: var(--taille-sm); margin: 0; }
        .apropos-corps { max-width: 640px; line-height: 1.9; color: var(--encre-doux); }
        .apropos-corps h2 {
            font-size: 1rem; font-weight: 600; color: var(--encre);
            margin: 3rem 0 0.75rem; padding-top: 2rem;
            border-top: 1px solid var(--bordure); letter-spacing: 0.01em;
        }
        .apropos-corps h2:first-of-type { border-top: none; padding-top: 0; margin-top: 0; }
        .apropos-corps p { margin: 0 0 1rem; }
        .apropos-corps p:last-child { margin: 0; }
        .apropos-corps a { color: var(--brun); }
        .apropos-corps ul { margin: 0 0 1rem; padding-left: 1.25rem; }
        .apropos-corps ul li { margin-bottom: 0.4rem; font-size: var(--taille-sm); line-height: 1.7; }
        .prompt-toggle {
            all: unset; box-sizing: border-box; font-family: Georgia, serif;
            font-size: var(--taille-xs); color: var(--brun); cursor: pointer;
            text-decoration: underline; text-underline-offset: 2px;
            margin: 0.5rem 0 0; display: inline-block;
        }
        .prompt-toggle:hover { color: var(--encre); }
        .prompt-bloc {
            display: none; margin-top: 1rem; background: var(--fond-doux);
            border: 1px solid var(--bordure); border-radius: var(--rayon); padding: 1rem 1.25rem;
        }
        .prompt-bloc.open { display: block; }
        .prompt-bloc pre {
            font-family: 'Courier New', monospace; font-size: 0.72rem; color: var(--encre-doux);
            line-height: 1.6; white-space: pre-wrap; word-break: break-word; margin: 0;
        }
        .apropos-note {
            background: var(--fond-doux); border-left: 3px solid var(--bordure-2);
            padding: 0.9rem 1.1rem; border-radius: 0 var(--rayon) var(--rayon) 0;
            font-size: var(--taille-sm); color: var(--encre-doux); margin: 1rem 0; line-height: 1.7;
        }
        /* ── Objectif collectif : 99 mots ── */
        .apropos-objectif {
            margin: 1.5rem 0 1.8rem;
        }

        .apropos-objectif-entete {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 0.3rem 1rem;
            margin: 0 0 0.55rem;
        }

        .apropos-objectif-titre {
            font-size: var(--taille-sm);
            font-weight: 600;
            color: var(--encre);
            margin: 0;
        }

        .apropos-compteur {
            font-size: var(--taille-sm);
            font-variant-numeric: tabular-nums;
            color: #6d6053;
            white-space: nowrap;
            margin: 0;
        }

        .apropos-progression {
            display: block;
            appearance: none;
            -webkit-appearance: none;
            width: 100%;
            height: 5px;
            padding: 0;
            border: 0;
            border-radius: 20px;
            overflow: hidden;
            background: #dcd5ca;
            accent-color: #786a59;
        }

        .apropos-progression::-webkit-progress-bar {
            background: #dcd5ca;
            border-radius: 20px;
        }

        .apropos-progression::-webkit-progress-value {
            background: #786a59;
            border-radius: 20px;
        }

        .apropos-progression::-moz-progress-bar {
            background: #786a59;
            border-radius: 20px;
        }

        .apropos-objectif-texte {
            margin: 0.55rem 0 0;
            color: #6d6053;
            font-size: var(--taille-sm);
            line-height: 1.65;
        }

        .apropos-corps .apropos-compteur,
        .apropos-corps .apropos-objectif-titre { margin: 0; }
        @media (max-width: 600px) {
            .page-header { flex-direction: column; align-items: flex-start; }
            .page-embleme { width: 42px; height: 42px; }
        }
    </style>
<script>
function togglePromptApropos(btn) {
    document.getElementById('prompt-complet').classList.toggle('open');
    var ouvert = document.getElementById('prompt-complet').classList.contains('open');
    btn.textContent = ouvert ? 'Masquer le prompt ←' : 'Voir le prompt complet →';
}
window.addEventListener('DOMContentLoaded', function() {
    var btn = document.getElementById('btn-prompt-apropos');
    if (btn) {
        var v = '<?= defined("PROMPT_VERSION") ? h(PROMPT_VERSION) : "" ?>';
        if (v) btn.textContent = 'Voir le prompt complet → v' + v;
    }
});
</script>
<link rel="icon" type="image/x-icon" href="/favicon.ico">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
</head>
<body>
<div class="container">

<header class="page-header">
    <div class="page-identite">
        <img src="Logo_DI.png" class="page-embleme" alt="" width="50" height="50">
        <div class="page-identite-texte">
            <h1 class="page-titre">Dictionnaire <span class="page-titre-imparfait">imparfait</span></h1>
            <p class="page-sous-titre">Pour habiter le monde autrement.</p>
        </div>
    </div>
    <?php $navPage = 'autre'; include __DIR__ . '/nav.php'; ?>
</header>

<div class="apropos-corps">

    <!-- ── 1. Le projet ── -->
    <h2>Le projet</h2>

    <p>Une langue vivante n'est jamais achevée. Elle évolue avec les usages et les sensibilités. Certains mots naissent d'une nécessité technique. D'autres parce que de nouvelles expériences cherchent encore leur nom.</p><p> Nommer, c'est choisir une façon de voir.</p>

    <p>Le projet repose sur trois principes.</p>

    <ul>
        <li><strong>L'être avant l'avoir :</strong> les mots de ce dictionnaire cherchent moins à désigner des objets qu'à exprimer des sensations, des perceptions et des manières d'habiter le monde.</li>
        <li><strong>L'humain avant la machine :</strong> l'intelligence artificielle générative est proposée comme un accompagnement facultatif. L'outil analyse et suggère, mais ne décide pas. La création comme la validation demeurent humaines.</li>
        <li><strong>Le mot avant le nom :</strong> aucun compte, aucune signature, aucune attribution individuelle. Les propositions retenues rejoignent un corpus commun, publié sous la seule bannière du Dictionnaire imparfait. Elles peuvent être relues et retravaillées afin de préserver la cohérence de l'ensemble.</li>
    </ul>
    
    <!-- ── 2. Ambition ── -->
    <h2>Ambition du projet</h2>

    <p>Constituer un recueil anonyme de quatre-vingt-dix-neuf mots, puis l'adresser à l'Académie française comme une proposition lexicographique. Plus largement, expérimenter une autre manière de fabriquer un dictionnaire : collaboratif dans sa création, éditorial dans sa sélection et libre dans son code. Que chacun puisse ensuite s'en emparer, créer d'autres dictionnaires et explorer d'autres territoires sensibles du langage.</p>

    <section class="apropos-objectif" aria-labelledby="apropos-objectif-titre">
        <div class="apropos-objectif-entete">
            <p class="apropos-objectif-titre" id="apropos-objectif-titre">Vers un dictionnaire de <?= $objectifMots ?> mots</p>
            <p class="apropos-compteur"><?= $nbMots ?> / <?= $objectifMots ?></p>
        </div>
        <progress class="apropos-progression"
                  value="<?= $progressionMots ?>"
                  max="<?= $objectifMots ?>"
                  aria-labelledby="apropos-objectif-titre"
                  aria-valuetext="<?= $nbMots ?> mots validés sur un objectif de <?= $objectifMots ?>">
            <?= $nbMots ?> / <?= $objectifMots ?>
        </progress>
    </section>

    <p>Le code source du projet est librement accessible sur <a href="https://github.com/ChB-1981/dictionnaire-imparfait.git" target="_blank" rel="noopener">GitHub</a>.</p>

    <!-- ── 3. Ce que contient une proposition ── -->
    <h2>Ce que contient une proposition</h2>

    <p>N'importe qui peut proposer un mot. Il peut être entièrement inventé, transformé à partir d'un mot existant, ressuscité d'un oubli, ou importé et adapté d'une autre langue.</p>

    <p>Une proposition comprend les éléments suivants.</p>

    <ul>
        <li><strong>Le mot</strong> avec sa nature grammaticale (nom commun, verbe, adjectif, etc.).</li>
        <li><strong>Les registres d'expérience</strong> avec les dimensions de l'existence que le mot explore.</li>
        <li><strong>La nature du mot :</strong> inventé, réactivé, importé ou ressuscité.</li>
        <li><strong>L'étymologie</strong> réelle ou inventée avec soin. Elle doit être crédible et cohérente avec le mot.</li>
        <li><strong>La définition principale</strong> avec son registre stylistique (littéraire, courant, poétique, etc.).</li>
        <li><strong>Une définition par extension</strong>, optionnelle, un sens second plus large ou métaphorique.</li>
        <li><strong>Un exemple d'usage</strong> qui montre le mot en situation.</li>
    </ul>

    <!-- ── 4. Conventions du dictionnaire ── -->
    <h2>Conventions du dictionnaire</h2>

    <ul>
        <li><strong>Pas d'écriture inclusive.</strong> Ce dictionnaire n'utilise pas l'écriture inclusive typographique. Ce choix n'a pas de vocation militante : il relève d'une ligne éditoriale visant à préserver une certaine neutralité formelle du dictionnaire.</li>
        <li><strong>Format de l'étymologie.</strong> L'étymologie suit une forme précise et volontairement sobre, proche des conventions dictionnairiques. Le modèle de langage aide l'utilisateur à respecter cette forme et à construire une étymologie cohérente et crédible.</li>
        <li><strong>Le prénom en M.</strong> Par une convention non expliquée, chaque exemple d'usage doit faire apparaître un prénom commençant par M. Cette règle n'a pas de justification. Elle fait partie du dictionnaire.</li>
    </ul>

    <!-- ── 5. Comment fonctionne l'analyse ── -->
    <h2>Comment fonctionne l'analyse facultative</h2>

    <p>Vous pouvez transmettre votre mot directement au comité de lecture, sans aucun recours à l'intelligence artificielle. Si vous choisissez l'analyse, votre proposition est soumise à un modèle de langage instruit pour se comporter comme un lexicographe. Des reformulations peuvent être proposées lorsque certaines définitions, formulations ou étymologies paraissent fragiles ou imprécises.</p>

    <p>L'analyse repose sur trois dimensions.</p>

    <ul>
        <li><strong>La conformité au projet avec huit critères binaires (oui/non).</strong> Le mot n'existe-t-il pas déjà en français ? La fiche est-elle cohérente avec la nature du mot déclarée ? Le mot éclaire-t-il une nuance du vécu ou du sensible ? etc.</li>
        <li><strong>La cohérence d'ensemble (noté sur 10).</strong> La construction du mot, sa définition, son étymologie et son exemple d'usage forment-ils un ensemble solide, clair et crédible ?</li>
        <li><strong>L'utilité lexicographique (noté sur 10).</strong> Le mot permet-il réellement de nommer une nuance du vécu, une perception ou une expérience encore peu formulée dans la langue ?</li>
    </ul>

    <p>Dans le parcours avec IA, un mot peut être soumis à la validation éditoriale à partir de 16 points, sans critère à zéro et sans blocage de conformité. Dans le parcours direct, aucun score n'est requis : les mêmes critères éditoriaux sont appréciés par le comité de lecture. La personne qui le propose peut le modifier autant de fois qu'elle le souhaite avant l'envoi définitif. Une fois transmise, la proposition ne peut plus être modifiée directement par cette personne ; elle peut toutefois être retravaillée par le comité de lecture.</p>

    <p>Aucune suggestion de l'intelligence artificielle ne sera formulée pour les propositions farfelues (mots imprononçables, écrits au hasard, etc.).</p>
    <p>Aucune suggestion de l'intelligence artificielle ne sera formulée pour les propositions qui remplissent tous les critères de conformité et atteignent la note de 20/20.</p>

<?php
$promptTexteApropos = require __DIR__ . '/prompt.php';
$promptAffiche      = preg_replace('/\{\$[^}]+\}/', '…', $promptTexteApropos);
?>
<p style="font-size:var(--taille-xs);color:var(--brun-clair);font-style:italic;margin-bottom:.5rem">
    L'analyse est réalisée par <strong style="font-style:normal;color:var(--encre-doux)"><?= h($config['openai']['model']) ?></strong> d'OpenAI.
    Version du prompt : <?= h(PROMPT_VERSION) ?> • mis à jour le <?= h(PROMPT_DATE) ?>
</p>
<button class="prompt-toggle" id="btn-prompt-apropos" onclick="togglePromptApropos(this)">
    Voir le prompt complet →
</button>
<div class="prompt-bloc" id="prompt-complet">
    <pre><?= h($promptAffiche) ?></pre>
</div>

    <!-- ── 6. Validation éditoriale ── -->
    <h2>Validation éditoriale</h2>

    <p>Ce dictionnaire est ouvert dans sa création et éditorial dans sa composition. Chaque proposition est examinée avant sa publication. Le comité de lecture peut la retenir, l'écarter ou la modifier, notamment dans son mot, sa définition, son étymologie et son exemple d'usage, afin de préserver la cohérence du corpus et l'esprit du dictionnaire.</p>

    <p>Cette relecture est aujourd'hui assurée par l'initiateur du projet et a vocation à devenir collective. Si l'envie vous prend de rejoindre un petit comité de lecture et de se retrouver dans un troquet pour flâner autour des mots et des gens, <a href="contact.php">écrivez-moi !</a></p>

    <p>Une proposition retenue rejoint le corpus sans signature ni attribution individuelle, sous la seule bannière du Dictionnaire imparfait. Son envoi autorise son examen, son adaptation et, si elle est retenue, sa publication et sa diffusion sous Licence Ouverte 2.0. Si elle ne l'est pas, vous en serez informé par email si vous avez renseigné votre adresse. Vous restez libre d'en soumettre une nouvelle version.</p>

    <!-- ── 7. Plasticité ── -->
    <h2>Plasticité</h2>

    <p>Les règles du projet demeurent humaines. Les failles aussi. Certaines propositions peuvent détourner l'esprit du dictionnaire tout en respectant ses formes apparentes.<br/>Aucune modération n'est parfaite.</p>
    <p>Si un mot vous semble insultant, dénigrant ou manifestement contraire à l'esprit du projet, vous pouvez le <a href="contact.php">signaler via la page de contact</a>.</p>
    <p>Les propositions signalées pourront être réexaminées et, le cas échéant, retirées.<br/>Le prompt pourra à l'usage être amélioré.</p>

    <!-- ── 8. Consommation ── -->
    <h2>Consommation</h2>

    <p>Le site appelle l'API du modèle uniquement lorsqu'une analyse est demandée. Une proposition directe ne génère aucun appel à ce service. Voici ce que représente une analyse avec les hypothèses retenues.</p>

    <?php
    $tokensEntree = 1500; $tokensSortie = 800; $tokensTotal = $tokensEntree + $tokensSortie;
    $kwhMin = 0.001; $kwhMax = 0.003; $eauFacteur = 0.5; $co2Facteur = 300;
    $nbAnalyses  = $nbMots * 2;
    $kwhTotalMin = round($nbAnalyses * $kwhMin, 3);
    $kwhTotalMax = round($nbAnalyses * $kwhMax, 3);
    $eauTotalMl1 = round($nbAnalyses * $kwhMin * $eauFacteur * 1000);
    $eauTotalMl2 = round($nbAnalyses * $kwhMax * $eauFacteur * 1000);
    $co2TotalMin = round($nbAnalyses * $kwhMin * $co2Facteur, 1);
    $co2TotalMax = round($nbAnalyses * $kwhMax * $co2Facteur, 1);
    ?>

    <p><strong>Par analyse</strong></p>
    <ul>
        <li><strong>Volume traité :</strong> environ <?= $tokensEntree ?> tokens en entrée (prompt + données du mot) et <?= $tokensSortie ?> en sortie (JSON d'analyse), soit <?= $tokensTotal ?> tokens au total.</li>
        <li><strong>Énergie :</strong> 0,001 à 0,003 kWh soit l'équivalent d'une ampoule LED allumée pendant 3 à 10 minutes.</li>
        <li><strong>Eau :</strong> 0,5 à 1,5 ml soit moins d'un quart de cuillère à café. Hypothèse : 0,5 L/kWh pour le refroidissement des datacenters.</li>
        <li><strong>CO₂ :</strong> 0,3 à 0,9 g soit l'équivalent de 2 à 5 mètres en voiture. Hypothèse : 300 g CO₂/kWh.</li>
    </ul>

    <?php if ($nbMots > 0): ?>
    <p><strong>Estimation pour les <?= $nbMots ?> mot<?= $nbMots > 1 ? 's' : '' ?> au dictionnaire</strong></p>
    <p style="font-size:var(--taille-xs);color:var(--brun-clair);font-style:italic;margin-top:-.4rem;margin-bottom:.75rem">
        Scénario indicatif : si tous les mots publiés avaient fait l'objet de deux analyses chacun. Il ne s'agit pas d'une mesure de la consommation réelle.
    </p>
    <ul>
        <li>Nombre d'analyses estimé : ~<?= $nbAnalyses ?>.</li>
        <li>Énergie : <?= $kwhTotalMin ?> à <?= $kwhTotalMax ?> kWh.</li>
        <li>Eau : <?= $eauTotalMl1 ?> à <?= $eauTotalMl2 ?> ml, soit <?= round($eauTotalMl1/1000, 2) ?> à <?= round($eauTotalMl2/1000, 2) ?> litres.</li>
        <li>CO₂ : <?= $co2TotalMin ?> à <?= $co2TotalMax ?> g.</li>
    </ul>
    <?php endif; ?>

    <p style="font-size:var(--taille-xs);color:var(--brun-clair);font-style:italic;line-height:1.6">
        Ces chiffres sont des ordres de grandeur sur la consommation des grands modèles de langage. Ils varient selon la longueur des propositions, la charge des serveurs et le nombre de révisions réelles.
    </p>

    <!-- ── 9. Administration ── -->
    <h2>Administration</h2>

    <p>Ce projet a été initié par <a href="https://charleshenriboisseau.fr" target="_blank" rel="noopener">Charles-Henri Boisseau</a>. Le site est hébergé par <a href="https://www.o2switch.fr/" target="_blank" rel="noopener">o2switch</a>.</p>

</div>

<?php include __DIR__ . '/footer.php'; ?>
</div>
</body>
</html>
