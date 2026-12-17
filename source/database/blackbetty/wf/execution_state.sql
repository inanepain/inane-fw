CREATE TABLE wf.execution_state (
	workflow_id         INT UNSIGNED NOT NULL,
	node_id             INT UNSIGNED NOT NULL,
	node_state          BLOB         NULL,
	node_activated_from BLOB         NULL,
	node_thread_id      INT UNSIGNED NOT NULL,
	PRIMARY KEY (workflow_id, node_id));
