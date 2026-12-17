CREATE TABLE gitea.action_schedule_spec (
	id          BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id     BIGINT       NULL,
	schedule_id BIGINT       NULL,
	next        BIGINT       NULL,
	prev        BIGINT       NULL,
	spec        VARCHAR(255) NULL,
	created     BIGINT       NULL,
	updated     BIGINT       NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_schedule_spec_next
	ON gitea.action_schedule_spec (next);

CREATE INDEX IDX_action_schedule_spec_repo_id
	ON gitea.action_schedule_spec (repo_id);

CREATE INDEX IDX_action_schedule_spec_schedule_id
	ON gitea.action_schedule_spec (schedule_id);
