-- Exécuter une seule fois après sauvegarde de la base (MySQL/MariaDB).
-- On conserve le statut technique historique, utilisé par le dictionnaire public.
-- La décision éditoriale est distincte ; aucun mot n'est supprimé.
ALTER TABLE dictionnaire_mots
    ADD COLUMN decision_editoriale VARCHAR(16) NULL DEFAULT NULL,
    ADD COLUMN decision_at DATETIME NULL DEFAULT NULL;

-- Reprise des propositions déjà transmises et des mots déjà publiés.
UPDATE dictionnaire_mots
SET decision_editoriale = 'a_statuer'
WHERE statut = 'en_attente' AND decision_editoriale IS NULL;

UPDATE dictionnaire_mots
SET decision_editoriale = 'valide', decision_at = updated_at
WHERE statut = 'finalise' AND decision_editoriale IS NULL;

-- Les anciens refus ont été classés en brouillon. Ne pas convertir
-- tous les brouillons : certains n'ont jamais été transmis.
-- Pour inventorier les refus potentiels (motif connu) :
-- SELECT id, mot_original, motif_refus FROM dictionnaire_mots
-- WHERE statut = 'brouillon' AND motif_refus IS NOT NULL AND motif_refus <> '';
-- Après contrôle manuel, pour un ID identifié comme ancien refus :
-- UPDATE dictionnaire_mots SET statut='en_attente', decision_editoriale='refuse',
--   decision_at=updated_at WHERE id=123 AND statut='brouillon';
