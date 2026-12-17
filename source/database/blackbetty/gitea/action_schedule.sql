CREATE TABLE gitea.action_schedule (
	id              BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	title           VARCHAR(255) NULL,
	specs           TEXT         NULL,
	repo_id         BIGINT       NULL,
	owner_id        BIGINT       NULL,
	workflow_id     VARCHAR(255) NULL,
	trigger_user_id BIGINT       NULL,
	ref             VARCHAR(255) NULL,
	commit_sha      VARCHAR(255) NULL,
	event           VARCHAR(255) NULL,
	event_payload   LONGTEXT     NULL,
	content         LONGBLOB     NULL,
	created         BIGINT       NULL,
	updated         BIGINT       NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_schedule_owner_id
	ON gitea.action_schedule (owner_id);

CREATE INDEX IDX_action_schedule_repo_id
	ON gitea.action_schedule (repo_id);
