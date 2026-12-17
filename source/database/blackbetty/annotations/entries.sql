CREATE TABLE annotations.entries (
	id                  INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	title               VARCHAR(340)                             NOT NULL,
	body                LONGTEXT                                 NOT NULL,
	body_rendered       LONGTEXT                                 NOT NULL,
	type                VARCHAR(255)                             NOT NULL,
	identifier_id       INT UNSIGNED                             NOT NULL,
	license_id          INT UNSIGNED                             NULL,
	anchor              VARCHAR(2000)                            NOT NULL,
	user_id             INT UNSIGNED                             NOT NULL,
	public              TINYINT(1)                               NOT NULL,
	removed_from_public TINYINT(1) DEFAULT 0                     NOT NULL,
	score               INT                                      NOT NULL,
	created_at          TIMESTAMP  DEFAULT '0000-00-00 00:00:00' NOT NULL,
	updated_at          TIMESTAMP  DEFAULT '0000-00-00 00:00:00' NOT NULL,
	CONSTRAINT entries_identifier_id_foreign
		FOREIGN KEY (identifier_id) REFERENCES annotations.identifiers (id),
	CONSTRAINT entries_license_id_foreign
		FOREIGN KEY (license_id) REFERENCES annotations.licenses (id),
	CONSTRAINT entries_user_id_foreign
		FOREIGN KEY (user_id) REFERENCES annotations.users (id))
	COLLATE = utf8mb4_unicode_ci;
