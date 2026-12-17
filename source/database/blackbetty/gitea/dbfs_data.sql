CREATE TABLE gitea.dbfs_data (
	id          BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	revision    BIGINT NOT NULL,
	meta_id     BIGINT NOT NULL,
	blob_offset BIGINT NOT NULL,
	blob_size   BIGINT NOT NULL,
	blob_data   BLOB   NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_dbfs_data_meta_offset
	ON gitea.dbfs_data (meta_id, blob_offset);
