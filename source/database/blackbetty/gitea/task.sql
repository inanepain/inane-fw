CREATE TABLE gitea.task (
	id              BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	doer_id         BIGINT NULL,
	owner_id        BIGINT NULL,
	repo_id         BIGINT NULL,
	type            INT    NULL,
	status          INT    NULL,
	start_time      BIGINT NULL,
	end_time        BIGINT NULL,
	payload_content TEXT   NULL,
	message         TEXT   NULL,
	created         BIGINT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_task_doer_id
	ON gitea.task (doer_id);

CREATE INDEX IDX_task_owner_id
	ON gitea.task (owner_id);

CREATE INDEX IDX_task_repo_id
	ON gitea.task (repo_id);

CREATE INDEX IDX_task_status
	ON gitea.task (status);
