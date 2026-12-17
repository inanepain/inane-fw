CREATE TABLE gitea.commit_status_summary (
	id         BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id    BIGINT      NULL,
	sha        VARCHAR(64) NOT NULL,
	state      VARCHAR(7)  NOT NULL,
	target_url TEXT        NULL,
	CONSTRAINT UQE_commit_status_summary_repo_id_sha
		UNIQUE (repo_id, sha))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_commit_status_summary_repo_id
	ON gitea.commit_status_summary (repo_id);

CREATE INDEX IDX_commit_status_summary_sha
	ON gitea.commit_status_summary (sha);
