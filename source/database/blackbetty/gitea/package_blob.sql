CREATE TABLE gitea.package_blob (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	size         BIGINT DEFAULT 0 NOT NULL,
	hash_md5     CHAR(32)         NOT NULL,
	hash_sha1    CHAR(40)         NOT NULL,
	hash_sha256  CHAR(64)         NOT NULL,
	hash_sha512  CHAR(128)        NOT NULL,
	created_unix BIGINT           NOT NULL,
	CONSTRAINT UQE_package_blob_md5
		UNIQUE (hash_md5),
	CONSTRAINT UQE_package_blob_sha1
		UNIQUE (hash_sha1),
	CONSTRAINT UQE_package_blob_sha256
		UNIQUE (hash_sha256),
	CONSTRAINT UQE_package_blob_sha512
		UNIQUE (hash_sha512))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_package_blob_created_unix
	ON gitea.package_blob (created_unix);

CREATE INDEX IDX_package_blob_hash_md5
	ON gitea.package_blob (hash_md5);

CREATE INDEX IDX_package_blob_hash_sha1
	ON gitea.package_blob (hash_sha1);

CREATE INDEX IDX_package_blob_hash_sha256
	ON gitea.package_blob (hash_sha256);

CREATE INDEX IDX_package_blob_hash_sha512
	ON gitea.package_blob (hash_sha512);
