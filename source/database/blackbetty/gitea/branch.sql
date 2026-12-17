CREATE TABLE gitea.branch (
	id             BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id        BIGINT       NULL,
	name           VARCHAR(255) NOT NULL,
	commit_id      VARCHAR(255) NULL,
	commit_message TEXT         NULL,
	pusher_id      BIGINT       NULL,
	is_deleted     TINYINT(1)   NULL,
	deleted_by_id  BIGINT       NULL,
	deleted_unix   BIGINT       NULL,
	commit_time    BIGINT       NULL,
	created_unix   BIGINT       NULL,
	updated_unix   BIGINT       NULL,
	CONSTRAINT UQE_branch_s
		UNIQUE (repo_id, name))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_branch_deleted_unix
	ON gitea.branch (deleted_unix);

CREATE INDEX IDX_branch_is_deleted
	ON gitea.branch (is_deleted);
