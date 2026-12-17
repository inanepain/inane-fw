CREATE TABLE annotations.votes (
	id         INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	type       TINYINT                                 NOT NULL,
	entry_id   INT UNSIGNED                            NOT NULL,
	user_id    INT UNSIGNED                            NOT NULL,
	created_at TIMESTAMP DEFAULT '0000-00-00 00:00:00' NOT NULL,
	updated_at TIMESTAMP DEFAULT '0000-00-00 00:00:00' NOT NULL,
	CONSTRAINT votes_entry_id_foreign
		FOREIGN KEY (entry_id) REFERENCES annotations.entries (id),
	CONSTRAINT votes_user_id_foreign
		FOREIGN KEY (user_id) REFERENCES annotations.users (id))
	COLLATE = utf8mb4_unicode_ci;
