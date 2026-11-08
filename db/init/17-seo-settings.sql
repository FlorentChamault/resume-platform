-- Réglages SEO pilotables depuis le bo (nouvelle section SEO), même table
-- clé/valeur que les couleurs (site_settings). setting_value élargi :
-- 32 caractères suffisaient pour des couleurs hex, pas pour une meta
-- description (~160 car.) ou le chemin d'une image OG.
ALTER TABLE site_settings MODIFY setting_value VARCHAR(500) NOT NULL;

INSERT INTO site_settings (setting_key, setting_value) VALUES
('seo_meta_description', ''),
('seo_og_image', ''),
('seo_twitter_handle', ''),
('seo_google_verification', ''),
('seo_robots_index', '1');
