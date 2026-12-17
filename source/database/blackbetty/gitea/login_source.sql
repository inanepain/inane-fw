CREATE TABLE gitea.login_source (
	id                BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	type              INT                     NULL,
	name              VARCHAR(255)            NULL,
	is_active         TINYINT(1)   DEFAULT 0  NOT NULL,
	is_sync_enabled   TINYINT(1)   DEFAULT 0  NOT NULL,
	cfg               TEXT                    NULL,
	created_unix      BIGINT                  NULL,
	updated_unix      BIGINT                  NULL,
	two_factor_policy VARCHAR(255) DEFAULT '' NOT NULL,
	CONSTRAINT UQE_login_source_name
		UNIQUE (name))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_login_source_created_unix
	ON gitea.login_source (created_unix);

CREATE INDEX IDX_login_source_is_active
	ON gitea.login_source (is_active);

CREATE INDEX IDX_login_source_is_sync_enabled
	ON gitea.login_source (is_sync_enabled);

CREATE INDEX IDX_login_source_updated_unix
	ON gitea.login_source (updated_unix);
