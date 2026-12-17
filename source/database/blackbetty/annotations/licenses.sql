CREATE TABLE annotations.licenses (
	id                 INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	license            LONGTEXT                                 NOT NULL,
	banned_from_public TINYINT(1) DEFAULT 0                     NOT NULL,
	created_at         TIMESTAMP  DEFAULT '0000-00-00 00:00:00' NOT NULL,
	updated_at         TIMESTAMP  DEFAULT '0000-00-00 00:00:00' NOT NULL)
	COLLATE = utf8mb4_unicode_ci;
