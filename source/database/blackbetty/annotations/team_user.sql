CREATE TABLE annotations.team_user (
	id         INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	team_id    INT UNSIGNED                            NOT NULL,
	user_id    INT UNSIGNED                            NOT NULL,
	role       VARCHAR(255)                            NOT NULL,
	created_at TIMESTAMP DEFAULT '0000-00-00 00:00:00' NOT NULL,
	updated_at TIMESTAMP DEFAULT '0000-00-00 00:00:00' NOT NULL,
	CONSTRAINT team_user_team_id_foreign
		FOREIGN KEY (team_id) REFERENCES annotations.teams (id),
	CONSTRAINT team_user_user_id_foreign
		FOREIGN KEY (user_id) REFERENCES annotations.users (id))
	COLLATE = utf8mb4_unicode_ci;
