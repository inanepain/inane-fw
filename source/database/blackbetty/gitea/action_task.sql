CREATE TABLE gitea.action_task (
	id                   BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	job_id               BIGINT       NULL,
	attempt              BIGINT       NULL,
	runner_id            BIGINT       NULL,
	status               INT          NULL,
	started              BIGINT       NULL,
	stopped              BIGINT       NULL,
	repo_id              BIGINT       NULL,
	owner_id             BIGINT       NULL,
	commit_sha           VARCHAR(255) NULL,
	is_fork_pull_request TINYINT(1)   NULL,
	token_hash           VARCHAR(255) NULL,
	token_salt           VARCHAR(255) NULL,
	token_last_eight     VARCHAR(255) NULL,
	log_filename         VARCHAR(255) NULL,
	log_in_storage       TINYINT(1)   NULL,
	log_length           BIGINT       NULL,
	log_size             BIGINT       NULL,
	log_indexes          LONGBLOB     NULL,
	log_expired          TINYINT(1)   NULL,
	created              BIGINT       NULL,
	updated              BIGINT       NULL,
	CONSTRAINT UQE_action_task_token_hash
		UNIQUE (token_hash))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_task_commit_sha
	ON gitea.action_task (commit_sha);

CREATE INDEX IDX_action_task_owner_id
	ON gitea.action_task (owner_id);

CREATE INDEX IDX_action_task_repo_id
	ON gitea.action_task (repo_id);

CREATE INDEX IDX_action_task_runner_id
	ON gitea.action_task (runner_id);

CREATE INDEX IDX_action_task_started
	ON gitea.action_task (started);

CREATE INDEX IDX_action_task_status
	ON gitea.action_task (status);

CREATE INDEX IDX_action_task_stopped_log_expired
	ON gitea.action_task (stopped, log_expired);

CREATE INDEX IDX_action_task_token_last_eight
	ON gitea.action_task (token_last_eight);

CREATE INDEX IDX_action_task_updated
	ON gitea.action_task (updated);
