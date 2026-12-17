CREATE TABLE wf.workflow (
	workflow_id      INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	workflow_name    VARCHAR(255)             NOT NULL,
	workflow_version INT UNSIGNED DEFAULT '1' NOT NULL,
	workflow_created INT                      NOT NULL,
	CONSTRAINT name_version
		UNIQUE (workflow_name, workflow_version));
