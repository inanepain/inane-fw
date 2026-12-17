CREATE TABLE develop.categories (
	id          INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	name        VARCHAR(256)                       NOT NULL,
	description TEXT                               NOT NULL,
	details     JSON                               NULL COMMENT 'Any extra properties or information about the user.',
	created     DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT 'Creation date and time of the entity.',
	modified    TIMESTAMP                          NULL ON UPDATE CURRENT_TIMESTAMP COMMENT 'Date and time of the last time entity was modified.',
	deleted     TIMESTAMP                          NULL COMMENT 'Null if not delete else timestamp when entity was deleted.');

CREATE INDEX idx_created
	ON develop.categories (created);

CREATE INDEX idx_deleted
	ON develop.categories (deleted);

CREATE INDEX idx_name
	ON develop.categories (name);
