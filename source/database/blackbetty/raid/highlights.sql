CREATE TABLE raid.highlights (
	id           INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	fk_champions INT UNSIGNED                        NOT NULL,
	highlight    TEXT                                NULL COMMENT 'Highlights, comments and reminders on and for champions',
	created      TIMESTAMP DEFAULT CURRENT_TIMESTAMP NULL,
	modified     TIMESTAMP                           NULL);

CREATE INDEX fk_highlights_champions1_idx
	ON raid.highlights (fk_champions);
