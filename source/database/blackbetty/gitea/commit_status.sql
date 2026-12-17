CREATE TABLE gitea.commit_status (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	`index`      BIGINT      NULL,
	repo_id      BIGINT      NULL,
	state        VARCHAR(7)  NOT NULL,
	sha          VARCHAR(64) NOT NULL,
	target_url   TEXT        NULL,
	description  TEXT        NULL,
	context_hash VARCHAR(64) NULL,
	context      TEXT        NULL,
	creator_id   BIGINT      NULL,
	created_unix BIGINT      NULL,
	updated_unix BIGINT      NULL,
	CONSTRAINT UQE_commit_status_repo_sha_index
		UNIQUE (repo_id, sha, `index`))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_commit_status_context_hash
	ON gitea.commit_status (context_hash);

CREATE INDEX IDX_commit_status_created_unix
	ON gitea.commit_status (created_unix);

CREATE INDEX IDX_commit_status_index
	ON gitea.commit_status (`index`);

CREATE INDEX IDX_commit_status_sha
	ON gitea.commit_status (sha);

CREATE INDEX IDX_commit_status_updated_unix
	ON gitea.commit_status (updated_unix);
