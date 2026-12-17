CREATE TABLE gitea.action_run_attempt (
	id                 BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id            BIGINT                  NULL,
	run_id             BIGINT                  NULL,
	attempt            BIGINT                  NULL,
	trigger_user_id    BIGINT                  NULL,
	concurrency_group  VARCHAR(255) DEFAULT '' NOT NULL,
	concurrency_cancel TINYINT(1)   DEFAULT 0  NOT NULL,
	status             INT                     NULL,
	started            BIGINT                  NULL,
	stopped            BIGINT                  NULL,
	created            BIGINT                  NULL,
	updated            BIGINT                  NULL,
	CONSTRAINT UQE_action_run_attempt_run_attempt
		UNIQUE (run_id, attempt))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_run_attempt_repo_concurrency_status
	ON gitea.action_run_attempt (repo_id, concurrency_group, status);
