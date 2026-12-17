CREATE TABLE annotations.teams (
	id         INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	name       VARCHAR(191)                            NOT NULL,
	access_key VARCHAR(500)                            NULL,
	created_at TIMESTAMP DEFAULT '0000-00-00 00:00:00' NOT NULL,
	updated_at TIMESTAMP DEFAULT '0000-00-00 00:00:00' NOT NULL,
	CONSTRAINT teams_name_unique
		UNIQUE (name))
	COLLATE = utf8mb4_unicode_ci;
