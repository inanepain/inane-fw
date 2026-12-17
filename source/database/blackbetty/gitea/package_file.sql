CREATE TABLE gitea.package_file (
	id            BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	version_id    BIGINT               NOT NULL,
	blob_id       BIGINT               NOT NULL,
	name          VARCHAR(255)         NOT NULL,
	lower_name    VARCHAR(255)         NOT NULL,
	composite_key VARCHAR(255)         NULL,
	is_lead       TINYINT(1) DEFAULT 0 NOT NULL,
	created_unix  BIGINT               NOT NULL,
	CONSTRAINT UQE_package_file_s
		UNIQUE (version_id, lower_name, composite_key))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_package_file_blob_id
	ON gitea.package_file (blob_id);

CREATE INDEX IDX_package_file_composite_key
	ON gitea.package_file (composite_key);

CREATE INDEX IDX_package_file_created_unix
	ON gitea.package_file (created_unix);

CREATE INDEX IDX_package_file_lower_name
	ON gitea.package_file (lower_name);

CREATE INDEX IDX_package_file_version_id
	ON gitea.package_file (version_id);
