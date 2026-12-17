CREATE TABLE gitea.secret (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	owner_id     BIGINT           NOT NULL,
	repo_id      BIGINT DEFAULT 0 NOT NULL,
	name         VARCHAR(255)     NOT NULL,
	data         LONGTEXT         NULL,
	created_unix BIGINT           NOT NULL,
	description  TEXT             NULL,
	CONSTRAINT UQE_secret_owner_repo_name
		UNIQUE (owner_id, repo_id, name))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_secret_owner_id
	ON gitea.secret (owner_id);

CREATE INDEX IDX_secret_repo_id
	ON gitea.secret (repo_id);
