CREATE TABLE annotations.users (
	id             INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	username       VARCHAR(191)                             NOT NULL,
	email          VARCHAR(300)                             NULL,
	password       VARCHAR(500)                             NOT NULL,
	moderator      TINYINT(1) DEFAULT 0                     NOT NULL,
	remember_token VARCHAR(500)                             NULL,
	created_at     TIMESTAMP  DEFAULT '0000-00-00 00:00:00' NOT NULL,
	updated_at     TIMESTAMP  DEFAULT '0000-00-00 00:00:00' NOT NULL,
	CONSTRAINT users_username_unique
		UNIQUE (username))
	COLLATE = utf8mb4_unicode_ci;
