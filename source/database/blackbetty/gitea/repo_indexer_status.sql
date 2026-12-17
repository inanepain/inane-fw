CREATE TABLE gitea.repo_indexer_status (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id      BIGINT        NULL,
	commit_sha   VARCHAR(64)   NULL,
	indexer_type INT DEFAULT 0 NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_repo_indexer_status_s
	ON gitea.repo_indexer_status (repo_id, indexer_type);
