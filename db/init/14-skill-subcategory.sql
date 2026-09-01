-- Sous-catégorie optionnelle au sein d'une catégorie de skills (ex: dans
-- "INFRA", distinguer "Cloud" de "On-premise"). Texte libre plutôt qu'une
-- nouvelle table normalisée : simple regroupement d'affichage, pas besoin
-- d'un cycle de vie propre (rename-once, cascade delete...) comme pour
-- skill_group.
ALTER TABLE skills ADD COLUMN subcategory VARCHAR(255) NULL AFTER skill_id_group;
