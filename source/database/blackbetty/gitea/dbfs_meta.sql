CREATE TABLE gitea.dbfs_meta (
	id               BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	full_path        VARCHAR(500) NOT NULL,
	block_size       BIGINT       NOT NULL,
	file_size        BIGINT       NOT NULL,
	create_timestamp BIGINT       NOT NULL,
	modify_timestamp BIGINT       NOT NULL,
	CONSTRAINT UQE_dbfs_meta_full_path
		UNIQUE (full_path))
	ROW_FORMAT = DYNAMIC;
