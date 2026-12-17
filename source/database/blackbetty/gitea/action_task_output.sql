CREATE TABLE gitea.action_task_output (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	task_id      BIGINT       NULL,
	output_key   VARCHAR(255) NULL,
	output_value MEDIUMTEXT   NULL,
	CONSTRAINT UQE_action_task_output_task_id_output_key
		UNIQUE (task_id, output_key))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_task_output_task_id
	ON gitea.action_task_output (task_id);
