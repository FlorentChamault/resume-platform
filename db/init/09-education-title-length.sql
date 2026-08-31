-- class_title en varchar(32) (schéma d'origine) tronquait silencieusement
-- les intitulés de diplôme un peu longs à la saisie (deux entrées existantes
-- coupées en plein mot). Alignée sur school_name/skill_name (varchar(255)).
ALTER TABLE education MODIFY class_title VARCHAR(255) DEFAULT NULL;
ALTER TABLE education MODIFY school_name VARCHAR(255) NOT NULL;
