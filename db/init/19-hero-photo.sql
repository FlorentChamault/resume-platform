-- Photo de fond personnalisable pour la section Hero (bo > Profile).
-- Utilisée par les templates qui ont un emplacement pour une photo de fond
-- dans leur hero (Kards, Freemo) ; NULL = valeur par défaut du template.
ALTER TABLE profile ADD COLUMN hero_photo VARCHAR(255) NULL AFTER photo;
