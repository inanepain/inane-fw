CREATE TABLE wf.variable_handler (
	workflow_id INT UNSIGNED NOT NULL,
	variable    VARCHAR(255) NULL,
	class       VARCHAR(255) NOT NULL,
	PRIMARY KEY (workflow_id, class),
	CONSTRAINT fk_workflow
		FOREIGN KEY (workflow_id) REFERENCES wf.workflow (workflow_id));
