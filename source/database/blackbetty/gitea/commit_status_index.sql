CREATE TABLE gitea.commit_status_index (
	id        BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id   BIGINT       NULL,
	sha       VARCHAR(255) NULL,
	max_index BIGINT       NULL,
	CONSTRAINT UQE_commit_status_index_repo_sha
		UNIQUE (repo_id, sha))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_commit_status_index_max_index
	ON gitea.commit_status_index (max_index);
