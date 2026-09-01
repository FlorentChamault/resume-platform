-- Couleurs personnalisables du CV (accent, texte foncé, fond) depuis le
-- bo, avec preview live. Clé/valeur générique plutôt que 3 colonnes
-- dédiées -> facile d'ajouter une couleur de plus sans migration.
CREATE TABLE site_settings (
  setting_key VARCHAR(64) NOT NULL,
  setting_value VARCHAR(32) NOT NULL,
  PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO site_settings (setting_key, setting_value) VALUES
('color_accent', '#FF0077'),
('color_dark', '#313131'),
('color_bg', '#151515');
