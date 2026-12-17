CREATE TABLE gitea.action_runner_token (
	id        BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	token     VARCHAR(255) NULL,
	owner_id  BIGINT       NULL,
	repo_id   BIGINT       NULL,
	is_active TINYINT(1)   NULL,
	created   BIGINT       NULL,
	updated   BIGINT       NULL,
	deleted   BIGINT       NULL,
	CONSTRAINT UQE_action_runner_token_token
		UNIQUE (token))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_runner_token_owner_id
	ON gitea.action_runner_token (owner_id);

CREATE INDEX IDX_action_runner_token_repo_id
	ON gitea.action_runner_token (repo_id);
