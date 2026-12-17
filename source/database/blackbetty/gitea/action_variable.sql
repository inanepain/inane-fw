CREATE TABLE gitea.action_variable (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	owner_id     BIGINT       NULL,
	repo_id      BIGINT       NULL,
	name         VARCHAR(255) NOT NULL,
	data         LONGTEXT     NOT NULL,
	created_unix BIGINT       NOT NULL,
	updated_unix BIGINT       NULL,
	description  TEXT         NULL,
	CONSTRAINT UQE_action_variable_owner_repo_name
		UNIQUE (owner_id, repo_id, name))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_variable_repo_id
	ON gitea.action_variable (repo_id);
