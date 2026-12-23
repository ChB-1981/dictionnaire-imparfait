# Dictionnaire imparfait — contribution facultative avec IA et modération
23 décembre 2026 — lot complet qui remplace le ZIP contribution-sans-IA précédent.

## 1. Sauvegarder et migrer avant de remplacer les fichiers PHP
- Sauvegarder la base MySQL/MariaDB et les fichiers actuellement en production.
- Sur une copie de la base, exécuter une seule fois migration_statuts.sql dans
  phpMyAdmin (onglet SQL, après avoir sélectionné la base du dictionnaire).
  Cette migration ajoute deux colonnes, ne modifie pas le type de statut
  existant, ne supprime aucun mot et reprend les propositions déjà transmises
  ainsi que les mots publiés.
- Les anciens refus étaient stockés en brouillon. Ils sont visibles dans
  l'onglet Brouillons. Les lignes avec un motif de refus connu peuvent être
  examinées et reclassées manuellement : voir les requêtes commentées dans
  migration_statuts.sql. Ne pas convertir tous les brouillons automatiquement
  car certains n'ont jamais été transmis.
- La migration est obligatoire avant de mettre en ligne ces fichiers.
  Si les colonnes existent déjà, ne pas relancer l'ALTER TABLE.

## 2. Déploiement
Remplacer ensemble les neuf fichiers PHP existants : admin.php, new.php,
save.php, analyse.php, edit_original.php, update_original.php, finalize.php,
apropos.php, confidentialite.php. Ajouter purge_emails.php à la racine.
Ne pas mettre en ligne le SQL ni ce document. Ne remplacer ni la base,
ni les autres pages, ni les assets, ni la configuration.

## 3. Fonctionnement
Statut technique (historique) et décision éditoriale (nouvelle colonne) :
- brouillon / NULL : non transmis ; pas de publication.
- en_attente / a_statuer : nouvelle proposition à traiter.
- en_attente / en_attente : proposition conservée pour plus tard.
- en_attente / refuse : proposition refusée, mais intégralement conservée.
- finalise / valide : proposition publiée.
Une décision peut être revue : seul « Valider et publier » publie le mot.
Les trois autres catégories éditoriales ne sont pas publiées.
Les brouillons ne sont pas des décisions.

Le parcours direct ne réalise aucun appel IA. La fiche de modération affiche
l'original, les champs complets et, si elle existe, l'analyse déjà effectuée.
Le parcours IA conserve le seuil existant de 16/20 avant transmission.
Les deux parcours notifient l'éditeur si config['contact']['email'] est
renseigné. La page de confirmation habituelle est conservée.

## 4. Notifications aux contributeurs
Choisir une décision, puis cocher « Envoyer un email au contributeur » si
souhaité. Le message et l'objet sont personnalisables, avec un modèle
différent pour valider, refuser ou conserver en attente. Aucun envoi sans
adresse renseignée et sans choix explicite. Remettre à statuer ne notifie pas.
En cas d'échec, la décision reste enregistrée : ouvrir sa catégorie et cocher
la notification à nouveau pour réessayer. Attention : une réponse positive de
mail() signifie que l'envoi a été accepté par le système de messagerie, pas
que le destinataire a reçu ou lu l'email. Aucun email réel envoyé lors de la
préparation de ce lot.

Les adresses encore disponibles restent conservées conformément à la politique
existante pour permettre un échange : au maximum trois mois après la décision
définitive (refus/validation) ou deux ans après la soumission. Les adresses déjà
supprimées par l'ancien code ne sont pas récupérables via ce lot.
La purge s'applique lors d'un accès admin et doit également être exécutée chaque
jour par une tâche planifiée de l'hébergeur (adapter le chemin absolu) :
  php /chemin/du/site/purge_emails.php
Elle efface exclusivement les adresses expirées ; les mots restent en base.

## 5. Recette sur une copie de production
- Vérifier les sauvegardes, exécuter la migration et lister les mots déjà
  publiés ; le compteur public ne doit pas changer.
- Vérifier les deux modes avec et sans consentement email, refus des champs
  obligatoires absents et absence d'appel IA pour la soumission directe.
- Faire une proposition directe, vérifier « À statuer », la définition et
  l'indication « Sans analyse IA ». Vérifier l'email éditeur.
- Tester l'ensemble du parcours IA et la transmission d'un mot admissible.
- Depuis « À statuer », mettre un mot en attente. Vérifier qu'il est conservé
  et non publié. Valider ensuite, vérifier sa publication, puis le refuser :
  il doit disparaître de la liste publique mais rester visible en administration.
- Tester la notification avec une adresse de test, notamment la personnalisation
  du sujet et du texte, puis un changement de statut sans notification.
- Vérifier la notification facultative sur les trois décisions et l'absence
  de mail pour un contributeur sans adresse. En cas d'échec d'envoi, vérifier
  que la décision est enregistrée et l'adresse reste disponible.
- Vérifier que les fichiers admin ne permettent pas de modifier des ressources
  sans session et jeton CSRF.
- Programmer la purge quotidienne et vérifier qu'elle ne supprime aucun mot.
- Tester les ressources, le rendu mobile et les pages À propos/Confidentialité.

L'environnement de préparation ne dispose pas de PHP ni d'une copie de la
base. Contrôles effectués : structure du code, syntaxe JavaScript et intégrité
du ZIP. Exécuter php -l sur chaque PHP et effectuer la recette avant production.
