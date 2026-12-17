CREATE TABLE gitea.auth_token (
	id           VARCHAR(255) NOT NULL
		PRIMARY KEY,
	token_hash   VARCHAR(255) NULL,
	user_id      BIGINT       NULL,
	expires_unix BIGINT       NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_auth_token_expires_unix
	ON gitea.auth_token (expires_unix);

CREATE INDEX IDX_auth_token_user_id
	ON gitea.auth_token (user_id);
