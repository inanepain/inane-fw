CREATE TABLE gitea.package_blob_upload (
	id               VARCHAR(255)     NOT NULL
		PRIMARY KEY,
	bytes_received   BIGINT DEFAULT 0 NOT NULL,
	hash_state_bytes BLOB             NULL,
	created_unix     BIGINT           NOT NULL,
	updated_unix     BIGINT           NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_package_blob_upload_updated_unix
	ON gitea.package_blob_upload (updated_unix);
