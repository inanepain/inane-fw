CREATE TABLE gitea.package_cleanup_rule (
	id              BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	enabled         TINYINT(1)   DEFAULT 0  NOT NULL,
	owner_id        BIGINT       DEFAULT 0  NOT NULL,
	type            VARCHAR(255)            NOT NULL,
	keep_count      INT          DEFAULT 0  NOT NULL,
	keep_pattern    VARCHAR(255) DEFAULT '' NOT NULL,
	remove_days     INT          DEFAULT 0  NOT NULL,
	remove_pattern  VARCHAR(255) DEFAULT '' NOT NULL,
	match_full_name TINYINT(1)   DEFAULT 0  NOT NULL,
	created_unix    BIGINT       DEFAULT 0  NOT NULL,
	updated_unix    BIGINT       DEFAULT 0  NOT NULL,
	CONSTRAINT UQE_package_cleanup_rule_s
		UNIQUE (owner_id, type))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_package_cleanup_rule_enabled
	ON gitea.package_cleanup_rule (enabled);

CREATE INDEX IDX_package_cleanup_rule_owner_id
	ON gitea.package_cleanup_rule (owner_id);

CREATE INDEX IDX_package_cleanup_rule_type
	ON gitea.package_cleanup_rule (type);
