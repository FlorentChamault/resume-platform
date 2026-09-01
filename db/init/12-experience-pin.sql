-- Quand plusieurs expériences sont "toujours d'actualité" (end_date NULL),
-- rien ne permettait de choisir laquelle afficher en premier -> flag
-- manuel pour la faire remonter en tête du Changelog.
ALTER TABLE experience ADD COLUMN pinned_top TINYINT(1) NOT NULL DEFAULT 0;
