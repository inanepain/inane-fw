CREATE TABLE gitea.access_token (
	id               BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	uid              BIGINT       NULL,
	name             VARCHAR(255) NULL,
	token_hash       VARCHAR(255) NULL,
	token_salt       VARCHAR(255) NULL,
	token_last_eight VARCHAR(255) NULL,
	scope            VARCHAR(255) NULL,
	created_unix     BIGINT       NULL,
	updated_unix     BIGINT       NULL,
	CONSTRAINT UQE_access_token_token_hash
		UNIQUE (token_hash))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_access_token_created_unix
	ON gitea.access_token (created_unix);

CREATE INDEX IDX_access_token_token_last_eight
	ON gitea.access_token (token_last_eight);

CREATE INDEX IDX_access_token_uid
	ON gitea.access_token (uid);

CREATE INDEX IDX_access_token_updated_unix
	ON gitea.access_token (updated_unix);
