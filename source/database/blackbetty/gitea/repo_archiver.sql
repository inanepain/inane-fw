CREATE TABLE gitea.repo_archiver (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id      BIGINT      NULL,
	type         INT         NULL,
	status       INT         NULL,
	commit_id    VARCHAR(64) NULL,
	created_unix BIGINT      NOT NULL,
	CONSTRAINT UQE_repo_archiver_s
		UNIQUE (repo_id, type, commit_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_repo_archiver_created_unix
	ON gitea.repo_archiver (created_unix);

CREATE INDEX IDX_repo_archiver_repo_id
	ON gitea.repo_archiver (repo_id);
