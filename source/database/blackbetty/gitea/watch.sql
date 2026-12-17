CREATE TABLE gitea.watch (
	id                    BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	user_id               BIGINT               NULL,
	repo_id               BIGINT               NULL,
	mode                  SMALLINT   DEFAULT 1 NOT NULL,
	created_unix          BIGINT               NULL,
	updated_unix          BIGINT               NULL,
	include_pull_requests TINYINT(1) DEFAULT 1 NOT NULL,
	include_issues        TINYINT(1) DEFAULT 1 NOT NULL,
	include_releases      TINYINT(1) DEFAULT 1 NOT NULL,
	CONSTRAINT UQE_watch_watch
		UNIQUE (user_id, repo_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_watch_created_unix
	ON gitea.watch (created_unix);

CREATE INDEX IDX_watch_repo_id
	ON gitea.watch (repo_id);

CREATE INDEX IDX_watch_updated_unix
	ON gitea.watch (updated_unix);
