CREATE TABLE gitea.mirror (
	id               BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id          BIGINT               NULL,
	`interval`       BIGINT               NULL,
	enable_prune     TINYINT(1) DEFAULT 1 NOT NULL,
	updated_unix     BIGINT               NULL,
	next_update_unix BIGINT               NULL,
	lfs_enabled      TINYINT(1) DEFAULT 0 NOT NULL,
	lfs_endpoint     TEXT                 NULL,
	remote_address   VARCHAR(2048)        NULL,
	last_sync_unix   BIGINT               NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_mirror_last_sync_unix
	ON gitea.mirror (last_sync_unix);

CREATE INDEX IDX_mirror_next_update_unix
	ON gitea.mirror (next_update_unix);

CREATE INDEX IDX_mirror_repo_id
	ON gitea.mirror (repo_id);

CREATE INDEX IDX_mirror_updated_unix
	ON gitea.mirror (updated_unix);
