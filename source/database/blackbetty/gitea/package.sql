CREATE TABLE gitea.package (
	id                BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	owner_id          BIGINT               NOT NULL,
	repo_id           BIGINT               NULL,
	type              VARCHAR(255)         NOT NULL,
	name              VARCHAR(255)         NOT NULL,
	lower_name        VARCHAR(255)         NOT NULL,
	semver_compatible TINYINT(1) DEFAULT 0 NOT NULL,
	is_internal       TINYINT(1) DEFAULT 0 NOT NULL,
	CONSTRAINT UQE_package_s
		UNIQUE (owner_id, type, lower_name))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_package_lower_name
	ON gitea.package (lower_name);

CREATE INDEX IDX_package_owner_id
	ON gitea.package (owner_id);

CREATE INDEX IDX_package_repo_id
	ON gitea.package (repo_id);

CREATE INDEX IDX_package_type
	ON gitea.package (type);
