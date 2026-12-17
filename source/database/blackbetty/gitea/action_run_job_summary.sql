CREATE TABLE gitea.action_run_job_summary (
	id             BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id        BIGINT                               NULL,
	run_id         BIGINT                               NULL,
	run_attempt_id BIGINT       DEFAULT 0               NOT NULL,
	job_id         BIGINT                               NULL,
	step_index     BIGINT                               NULL,
	content        LONGTEXT                             NULL,
	content_type   VARCHAR(255) DEFAULT 'text/markdown' NOT NULL,
	content_size   BIGINT       DEFAULT 0               NOT NULL,
	created        BIGINT                               NULL,
	updated        BIGINT                               NULL,
	CONSTRAINT UQE_action_run_job_summary_summary_key
		UNIQUE (repo_id, run_id, run_attempt_id, job_id, step_index))
	ROW_FORMAT = DYNAMIC;
