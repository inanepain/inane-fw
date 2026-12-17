CREATE TABLE annotations.identifiers (
	id                 INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	docset_name        VARCHAR(340)                             NOT NULL,
	docset_filename    VARCHAR(340)                             NOT NULL,
	docset_platform    VARCHAR(340)                             NOT NULL,
	docset_bundle      VARCHAR(340)                             NOT NULL,
	docset_version     VARCHAR(340)                             NOT NULL,
	page_path          LONGTEXT                                 NOT NULL,
	page_title         VARCHAR(340)                             NOT NULL,
	httrack_source     LONGTEXT                                 NOT NULL,
	banned_from_public TINYINT(1) DEFAULT 0                     NOT NULL,
	created_at         TIMESTAMP  DEFAULT '0000-00-00 00:00:00' NOT NULL,
	updated_at         TIMESTAMP  DEFAULT '0000-00-00 00:00:00' NOT NULL)
	COLLATE = utf8mb4_unicode_ci;
