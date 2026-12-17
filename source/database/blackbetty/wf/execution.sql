CREATE TABLE wf.execution (
	execution_id             INT UNSIGNED AUTO_INCREMENT,
	workflow_id              INT UNSIGNED NOT NULL,
	execution_parent         INT UNSIGNED NOT NULL,
	execution_started        INT UNSIGNED NOT NULL,
	execution_suspended      INT UNSIGNED NOT NULL,
	execution_variables      BLOB         NULL,
	execution_waiting_for    BLOB         NULL,
	execution_threads        BLOB         NULL,
	execution_next_thread_id INT UNSIGNED NOT NULL,
	PRIMARY KEY (execution_id, workflow_id),
	CONSTRAINT execution_parent
		UNIQUE (execution_parent),
	CONSTRAINT fk_execution
		FOREIGN KEY (execution_id) REFERENCES wf.execution (execution_parent),
	CONSTRAINT fk_execution_workflow
		FOREIGN KEY (workflow_id) REFERENCES wf.workflow (workflow_id));
