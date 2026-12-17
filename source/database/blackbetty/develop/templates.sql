CREATE TABLE develop.templates (
	id          VARCHAR(36)                        NOT NULL COMMENT 'Unique identifier. When left as NULL results is the creation of a UUID v1.'
		PRIMARY KEY,
	name        VARCHAR(45)                        NOT NULL COMMENT 'Entity name.',
	description TEXT                               NOT NULL COMMENT 'Entity description.',
	details     JSON                               NULL COMMENT 'Any extra properties or information about the entity.',
	created     DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT 'Creation date and time of the entity.',
	modified    TIMESTAMP                          NULL ON UPDATE CURRENT_TIMESTAMP COMMENT 'Date and time of the last time entity was modified.',
	deleted     TIMESTAMP                          NULL COMMENT 'Null if not delete else timestamp when entity was deleted.',
	CONSTRAINT name_UNIQUE
		UNIQUE (name),
	CONSTRAINT IS_UUID
		CHECK (IS_UUID(`id`)))
	COMMENT 'Table template with the basic columns, triggers and checks setup.';

CREATE INDEX idx_created
	ON develop.templates (created);

CREATE INDEX idx_deleted
	ON develop.templates (deleted);

CREATE INDEX idx_modified
	ON develop.templates (modified);

GRANT DELETE, INSERT, SELECT, UPDATE ON TABLE develop.templates TO mysql_rest_service_data_provider;
