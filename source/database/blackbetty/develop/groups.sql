CREATE TABLE develop.`groups` (
	id       INT UNSIGNED AUTO_INCREMENT COMMENT 'Group unique identifier'
		PRIMARY KEY,
	name     VARCHAR(45)                        NOT NULL COMMENT 'Group name',
	details  JSON                               NULL COMMENT 'Any extra properties or information about the user.',
	created  DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT 'Creation date and time of the entity.',
	modified TIMESTAMP                          NULL ON UPDATE CURRENT_TIMESTAMP COMMENT 'Date and time of the last time entity was modified.',
	deleted  TIMESTAMP                          NULL COMMENT 'Null if not delete else timestamp when entity was deleted.')
	COMMENT 'Develop groups';

CREATE INDEX idx_created
	ON develop.`groups` (created);

CREATE INDEX idx_deleted
	ON develop.`groups` (deleted);

CREATE INDEX idx_name
	ON develop.`groups` (name);

GRANT DELETE, INSERT, SELECT, UPDATE ON TABLE develop.`groups` TO mysql_rest_service_data_provider;
