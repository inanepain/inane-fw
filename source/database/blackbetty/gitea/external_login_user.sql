CREATE TABLE gitea.external_login_user (
	external_id         VARCHAR(255) NOT NULL,
	user_id             BIGINT       NOT NULL,
	login_source_id     BIGINT       NOT NULL,
	raw_data            TEXT         NULL,
	provider            VARCHAR(25)  NULL,
	email               VARCHAR(255) NULL,
	name                VARCHAR(255) NULL,
	first_name          VARCHAR(255) NULL,
	last_name           VARCHAR(255) NULL,
	nick_name           VARCHAR(255) NULL,
	description         VARCHAR(255) NULL,
	avatar_url          TEXT         NULL,
	location            VARCHAR(255) NULL,
	access_token        TEXT         NULL,
	access_token_secret TEXT         NULL,
	refresh_token       TEXT         NULL,
	expires_at          DATETIME     NULL,
	PRIMARY KEY (external_id, login_source_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_external_login_user_provider
	ON gitea.external_login_user (provider);

CREATE INDEX IDX_external_login_user_user_id
	ON gitea.external_login_user (user_id);
