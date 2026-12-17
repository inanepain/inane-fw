CREATE TABLE gitea.action_task_step (
	id         BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	name       VARCHAR(255) NULL,
	task_id    BIGINT       NULL,
	`index`    BIGINT       NULL,
	repo_id    BIGINT       NULL,
	status     INT          NULL,
	log_index  BIGINT       NULL,
	log_length BIGINT       NULL,
	started    BIGINT       NULL,
	stopped    BIGINT       NULL,
	created    BIGINT       NULL,
	updated    BIGINT       NULL,
	CONSTRAINT UQE_action_task_step_task_index
		UNIQUE (task_id, `index`))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_task_step_index
	ON gitea.action_task_step (`index`);

CREATE INDEX IDX_action_task_step_repo_id
	ON gitea.action_task_step (repo_id);

CREATE INDEX IDX_action_task_step_status
	ON gitea.action_task_step (status);

CREATE INDEX IDX_action_task_step_task_id
	ON gitea.action_task_step (task_id);
