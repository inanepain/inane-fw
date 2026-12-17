CREATE TABLE gitea.lfs_meta_object (
	id            BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	oid           VARCHAR(255) NOT NULL,
	size          BIGINT       NOT NULL,
	repository_id BIGINT       NOT NULL,
	created_unix  BIGINT       NULL,
	updated_unix  BIGINT       NULL,
	CONSTRAINT UQE_lfs_meta_object_s
		UNIQUE (oid, repository_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_lfs_meta_object_oid
	ON gitea.lfs_meta_object (oid);

CREATE INDEX IDX_lfs_meta_object_repository_id
	ON gitea.lfs_meta_object (repository_id);

CREATE INDEX IDX_lfs_meta_object_updated_unix
	ON gitea.lfs_meta_object (updated_unix);
