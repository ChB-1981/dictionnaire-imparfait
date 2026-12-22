# Mise à jour éditoriale, licence et confidentialité

## Fichiers à remplacer

- `apropos.php`
- `new.php`
- `footer.php`
- `confirmation.php`
- `contact.php`
- `edit_original.php`
- `analyse.php`
- `save.php`

## Fichiers à ajouter

- `licence.php`
- `confidentialite.php`

## Vérification indispensable après mise en ligne

Le formulaire exige désormais côté navigateur et côté serveur l'acceptation des conditions de contribution. Une adresse électronique n'est enregistrée que si elle est valide et si la case de consentement correspondante est cochée.

La durée de conservation annoncée doit aussi être appliquée techniquement. Il faut prévoir une tâche planifiée qui efface `email_contributeur` :

- trois mois après la décision définitive concernant la proposition ;
- dans tous les cas, deux ans après son envoi.

Cette purge n'est pas incluse dans le présent lot, car elle dépend des noms exacts des colonnes de dates et des statuts disponibles dans la base de production ainsi que du dispositif de tâches planifiées de l'hébergement.

Il est également recommandé de journaliser la date et la version des conditions acceptées lors de chaque nouvelle proposition. Cela nécessite une petite évolution du schéma de base de données, à réaliser à partir du schéma réellement déployé.

## Test rapide

1. Envoyer une proposition sans accepter les conditions : elle doit être refusée.
2. Saisir un email sans cocher son consentement : l'envoi doit être refusé.
3. Envoyer une proposition sans email, mais avec les conditions acceptées : l'envoi doit fonctionner.
4. Vérifier les liens « Licence et réutilisation » et « Confidentialité » dans le footer.
5. Vérifier le parcours jusqu'à la transmission au comité de lecture et la page de confirmation.
