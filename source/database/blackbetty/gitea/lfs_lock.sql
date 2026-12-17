CREATE TABLE gitea.lfs_lock (
	id       BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id  BIGINT   NOT NULL,
	owner_id BIGINT   NOT NULL,
	path     TEXT     NULL,
	created  DATETIME NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_lfs_lock_owner_id
	ON gitea.lfs_lock (owner_id);

CREATE INDEX IDX_lfs_lock_repo_id
	ON gitea.lfs_lock (repo_id);
