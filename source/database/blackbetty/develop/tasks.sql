CREATE TABLE develop.tasks (
	id       INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	name     VARCHAR(45)                                               NOT NULL,
	details  JSON                                                      NULL COMMENT 'Any extra properties or information about the user.',
	status   ENUM ('todo', 'active', 'done') DEFAULT 'todo'            NOT NULL,
	created  DATETIME                        DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT 'Creation date and time of the entity.',
	modified TIMESTAMP                                                 NULL ON UPDATE CURRENT_TIMESTAMP COMMENT 'Date and time of the last time entity was modified.',
	deleted  TIMESTAMP                                                 NULL COMMENT 'Null if not delete else timestamp when entity was deleted.',
	CONSTRAINT name_UNIQUE
		UNIQUE (name));

CREATE INDEX idx_created
	ON develop.tasks (created);

CREATE INDEX idx_deleted
	ON develop.tasks (deleted);
