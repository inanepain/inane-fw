CREATE TABLE wf.node (
	node_id            INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	workflow_id        INT UNSIGNED NOT NULL,
	node_class         VARCHAR(255) NOT NULL,
	node_configuration BLOB         NULL,
	CONSTRAINT fk_workflow_id
		FOREIGN KEY (workflow_id) REFERENCES wf.workflow (workflow_id));
