CREATE TABLE gitea.repo_unit (
	id                    BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id               BIGINT        NULL,
	type                  INT           NULL,
	config                TEXT          NULL,
	created_unix          BIGINT        NULL,
	everyone_access_mode  INT DEFAULT 0 NOT NULL,
	anonymous_access_mode INT DEFAULT 0 NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_repo_unit_created_unix
	ON gitea.repo_unit (created_unix);

CREATE INDEX IDX_repo_unit_s
	ON gitea.repo_unit (repo_id, type);
