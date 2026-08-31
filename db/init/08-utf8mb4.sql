-- Les tables du dump d'origine (2016) sont restées en latin1, qui ne
-- supporte ni les emojis ni la majorité des caractères Unicode au-delà du
-- jeu latin de base. Les tables créées depuis (visits, projects, etc.)
-- étaient déjà en utf8mb4. On aligne les tables historiques dessus.
ALTER TABLE admin        CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE education    CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- experience.company_name/job_title/description/history sont en
-- varchar(4096) (surdimensionnement hérité, jamais nécessaire pour du
-- texte de ce type) : 4 x 4096 x 4 octets (utf8mb4) dépasse la limite de
-- ligne InnoDB (65535 o). On les passe en TEXT (sémantiquement plus
-- correct, aucun changement requis côté PHP/PDO) avant la conversion.
ALTER TABLE experience MODIFY company_name TEXT, MODIFY job_title TEXT, MODIFY description TEXT, MODIFY history TEXT;
ALTER TABLE experience   CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE profile      CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE skills       CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE skill_group  CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
