CREATE TABLE gitea.action_tasks_version (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	owner_id     BIGINT NULL,
	repo_id      BIGINT NULL,
	version      BIGINT NULL,
	created_unix BIGINT NULL,
	updated_unix BIGINT NULL,
	CONSTRAINT UQE_action_tasks_version_owner_repo
		UNIQUE (owner_id, repo_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_tasks_version_repo_id
	ON gitea.action_tasks_version (repo_id);
