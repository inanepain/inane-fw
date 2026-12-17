CREATE TABLE gitea.action_run (
	id                   BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	title                VARCHAR(255)           NULL,
	repo_id              BIGINT                 NULL,
	owner_id             BIGINT                 NULL,
	workflow_id          VARCHAR(255)           NULL,
	`index`              BIGINT                 NULL,
	trigger_user_id      BIGINT                 NULL,
	schedule_id          BIGINT                 NULL,
	ref                  VARCHAR(255)           NULL,
	commit_sha           VARCHAR(255)           NULL,
	is_fork_pull_request TINYINT(1)             NULL,
	need_approval        TINYINT(1)             NULL,
	approved_by          BIGINT                 NULL,
	event                VARCHAR(255)           NULL,
	event_payload        LONGTEXT               NULL,
	trigger_event        VARCHAR(255)           NULL,
	status               INT                    NULL,
	version              INT         DEFAULT 0  NULL,
	started              BIGINT                 NULL,
	stopped              BIGINT                 NULL,
	previous_duration    BIGINT                 NULL,
	created              BIGINT                 NULL,
	updated              BIGINT                 NULL,
	raw_concurrency      VARCHAR(255)           NULL,
	latest_attempt_id    BIGINT      DEFAULT 0  NOT NULL,
	workflow_repo_id     BIGINT      DEFAULT 0  NOT NULL,
	workflow_commit_sha  VARCHAR(64) DEFAULT '' NOT NULL,
	is_scoped_run        TINYINT(1)  DEFAULT 0  NOT NULL,
	CONSTRAINT UQE_action_run_repo_index
		UNIQUE (repo_id, `index`))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_run_approved_by
	ON gitea.action_run (approved_by);

CREATE INDEX IDX_action_run_commit_sha
	ON gitea.action_run (commit_sha);

CREATE INDEX IDX_action_run_latest_attempt_id
	ON gitea.action_run (latest_attempt_id);

CREATE INDEX IDX_action_run_owner_id
	ON gitea.action_run (owner_id);

CREATE INDEX IDX_action_run_ref
	ON gitea.action_run (ref);

CREATE INDEX IDX_action_run_repo_status
	ON gitea.action_run (repo_id, status);

CREATE INDEX IDX_action_run_status
	ON gitea.action_run (status);

CREATE INDEX IDX_action_run_trigger_user_id
	ON gitea.action_run (trigger_user_id);

CREATE INDEX IDX_action_run_workflow_id
	ON gitea.action_run (workflow_id);
