CREATE TABLE gitea.push_mirror (
	id             BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id        BIGINT               NULL,
	remote_name    VARCHAR(255)         NULL,
	remote_address VARCHAR(2048)        NULL,
	sync_on_commit TINYINT(1) DEFAULT 1 NOT NULL,
	`interval`     BIGINT               NULL,
	created_unix   BIGINT               NULL,
	last_update    BIGINT               NULL,
	last_error     TEXT                 NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_push_mirror_last_update
	ON gitea.push_mirror (last_update);

CREATE INDEX IDX_push_mirror_repo_id
	ON gitea.push_mirror (repo_id);
