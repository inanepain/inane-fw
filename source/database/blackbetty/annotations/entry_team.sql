CREATE TABLE annotations.entry_team (
	id                INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	entry_id          INT UNSIGNED                             NOT NULL,
	team_id           INT UNSIGNED                             NOT NULL,
	removed_from_team TINYINT(1) DEFAULT 0                     NOT NULL,
	created_at        TIMESTAMP  DEFAULT '0000-00-00 00:00:00' NOT NULL,
	updated_at        TIMESTAMP  DEFAULT '0000-00-00 00:00:00' NOT NULL,
	CONSTRAINT entry_team_entry_id_foreign
		FOREIGN KEY (entry_id) REFERENCES annotations.entries (id),
	CONSTRAINT entry_team_team_id_foreign
		FOREIGN KEY (team_id) REFERENCES annotations.teams (id))
	COLLATE = utf8mb4_unicode_ci;
