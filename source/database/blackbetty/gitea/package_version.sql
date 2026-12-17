CREATE TABLE gitea.package_version (
	id             BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	package_id     BIGINT               NOT NULL,
	creator_id     BIGINT     DEFAULT 0 NOT NULL,
	version        VARCHAR(255)         NOT NULL,
	lower_version  VARCHAR(255)         NOT NULL,
	created_unix   BIGINT               NOT NULL,
	is_internal    TINYINT(1) DEFAULT 0 NOT NULL,
	metadata_json  LONGTEXT             NULL,
	download_count BIGINT     DEFAULT 0 NOT NULL,
	CONSTRAINT UQE_package_version_s
		UNIQUE (package_id, lower_version))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_package_version_created_unix
	ON gitea.package_version (created_unix);

CREATE INDEX IDX_package_version_is_internal
	ON gitea.package_version (is_internal);

CREATE INDEX IDX_package_version_lower_version
	ON gitea.package_version (lower_version);

CREATE INDEX IDX_package_version_package_id
	ON gitea.package_version (package_id);
