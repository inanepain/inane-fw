CREATE TABLE gitea.action_run_job (
	id                         BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	run_id                     BIGINT                  NULL,
	repo_id                    BIGINT                  NULL,
	owner_id                   BIGINT                  NULL,
	commit_sha                 VARCHAR(255)            NULL,
	is_fork_pull_request       TINYINT(1)              NULL,
	name                       VARCHAR(255)            NULL,
	attempt                    BIGINT                  NULL,
	workflow_payload           BLOB                    NULL,
	job_id                     VARCHAR(255)            NULL,
	needs                      TEXT                    NULL,
	runs_on                    TEXT                    NULL,
	task_id                    BIGINT                  NULL,
	status                     INT                     NULL,
	started                    BIGINT                  NULL,
	stopped                    BIGINT                  NULL,
	created                    BIGINT                  NULL,
	updated                    BIGINT                  NULL,
	raw_concurrency            VARCHAR(255)            NULL,
	is_concurrency_evaluated   TINYINT(1)              NULL,
	concurrency_group          VARCHAR(255) DEFAULT '' NOT NULL,
	concurrency_cancel         TINYINT(1)   DEFAULT 0  NOT NULL,
	token_permissions          TEXT                    NULL,
	run_attempt_id             BIGINT       DEFAULT 0  NOT NULL,
	attempt_job_id             BIGINT       DEFAULT 0  NOT NULL,
	source_task_id             BIGINT       DEFAULT 0  NOT NULL,
	workflow_source_repo_id    BIGINT       DEFAULT 0  NOT NULL,
	workflow_source_commit_sha VARCHAR(64)  DEFAULT '' NOT NULL,
	is_reusable_caller         TINYINT(1)   DEFAULT 0  NOT NULL,
	parent_job_id              BIGINT       DEFAULT 0  NOT NULL,
	call_uses                  VARCHAR(512) DEFAULT '' NOT NULL,
	call_secrets               LONGTEXT                NULL,
	call_payload               LONGTEXT                NULL,
	is_expanded                TINYINT(1)   DEFAULT 0  NOT NULL,
	reusable_workflow_content  LONGBLOB                NULL,
	continue_on_error          TINYINT(1)   DEFAULT 0  NOT NULL,
	max_parallel               INT          DEFAULT 0  NOT NULL,
	is_matrix_deferred         TINYINT(1)   DEFAULT 0  NOT NULL,
	deferred_matrix_payload    LONGBLOB                NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_run_job_attempt_job_id
	ON gitea.action_run_job (attempt_job_id);

CREATE INDEX IDX_action_run_job_commit_sha
	ON gitea.action_run_job (commit_sha);

CREATE INDEX IDX_action_run_job_owner_id
	ON gitea.action_run_job (owner_id);

CREATE INDEX IDX_action_run_job_parent_job_id
	ON gitea.action_run_job (parent_job_id);

CREATE INDEX IDX_action_run_job_pickup
	ON gitea.action_run_job (task_id, status, updated);

CREATE INDEX IDX_action_run_job_repo_concurrency
	ON gitea.action_run_job (repo_id, concurrency_group);

CREATE INDEX IDX_action_run_job_repo_status
	ON gitea.action_run_job (repo_id, status);

CREATE INDEX IDX_action_run_job_run_attempt_id
	ON gitea.action_run_job (run_attempt_id);

CREATE INDEX IDX_action_run_job_run_id
	ON gitea.action_run_job (run_id);

CREATE INDEX IDX_action_run_job_status
	ON gitea.action_run_job (status);

CREATE INDEX IDX_action_run_job_updated
	ON gitea.action_run_job (updated);
