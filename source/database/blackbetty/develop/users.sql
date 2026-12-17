CREATE TABLE develop.users (
	id          INT UNSIGNED AUTO_INCREMENT COMMENT 'Unique identification for an User .'
		PRIMARY KEY,
	fk_groups   INT UNSIGNED                       NOT NULL,
	name        VARCHAR(45) AS (CONCAT_WS(_utf8mb4' ', `first_name`, `middle_name`, `last_name`)) STORED,
	first_name  VARCHAR(30)                        NOT NULL COMMENT 'Forename.',
	middle_name VARCHAR(30)                        NULL COMMENT 'Middle name if any.',
	last_name   VARCHAR(30)                        NOT NULL COMMENT 'Surname.',
	email       VARCHAR(50)                        NULL COMMENT 'Email address.',
	details     JSON                               NULL COMMENT 'Any extra properties or information about the user.',
	created     DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT 'When created.',
	modified    TIMESTAMP                          NULL ON UPDATE CURRENT_TIMESTAMP COMMENT 'When last changed but not created.',
	deleted     TIMESTAMP                          NULL COMMENT 'Null if not delete else timestamp when deleted.',
	CONSTRAINT fk_users_groups1
		FOREIGN KEY (fk_groups) REFERENCES develop.`groups` (id))
	COMMENT 'Users of the develop system.';

CREATE INDEX fk_users_groups1_idx
	ON develop.users (fk_groups);

CREATE INDEX idx_created
	ON develop.users (created);

CREATE INDEX idx_deleted
	ON develop.users (deleted);

CREATE INDEX idx_email
	ON develop.users (email);

GRANT DELETE, INSERT, SELECT, UPDATE ON TABLE develop.users TO mysql_rest_service_data_provider;
