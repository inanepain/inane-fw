CREATE TABLE gitea.access (
	id      BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	user_id BIGINT NULL,
	repo_id BIGINT NULL,
	mode    INT    NULL,
	CONSTRAINT UQE_access_s
		UNIQUE (user_id, repo_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_access_repo_id
	ON gitea.access (repo_id);
