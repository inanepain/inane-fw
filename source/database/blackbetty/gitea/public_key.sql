CREATE TABLE gitea.public_key (
	id              BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	owner_id        BIGINT               NOT NULL,
	name            VARCHAR(255)         NOT NULL,
	fingerprint     VARCHAR(255)         NOT NULL,
	content         MEDIUMTEXT           NOT NULL,
	mode            INT        DEFAULT 2 NOT NULL,
	type            INT        DEFAULT 1 NOT NULL,
	login_source_id BIGINT     DEFAULT 0 NOT NULL,
	created_unix    BIGINT               NULL,
	updated_unix    BIGINT               NULL,
	verified        TINYINT(1) DEFAULT 0 NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_public_key_fingerprint
	ON gitea.public_key (fingerprint);

CREATE INDEX IDX_public_key_owner_id
	ON gitea.public_key (owner_id);
