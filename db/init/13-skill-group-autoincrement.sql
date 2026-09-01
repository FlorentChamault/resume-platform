-- id_skill_group était un simple INT sans AUTO_INCREMENT (categories
-- figées depuis le dump d'origine, jamais gérées depuis le bo) -> il
-- fallait un id manuel pour insérer une catégorie. Nécessaire pour la
-- nouvelle gestion des catégories (ajout/suppression) dans le bo.
ALTER TABLE skill_group MODIFY id_skill_group INT NOT NULL AUTO_INCREMENT;
