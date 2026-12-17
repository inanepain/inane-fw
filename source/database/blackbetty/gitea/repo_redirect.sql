CREATE TABLE gitea.repo_redirect (
	id               BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	owner_id         BIGINT       NULL,
	lower_name       VARCHAR(255) NOT NULL,
	redirect_repo_id BIGINT       NULL,
	CONSTRAINT UQE_repo_redirect_s
		UNIQUE (owner_id, lower_name))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_repo_redirect_lower_name
	ON gitea.repo_redirect (lower_name);
