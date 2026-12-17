CREATE TABLE gitea.oauth2_grant (
	id             BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	user_id        BIGINT           NULL,
	application_id BIGINT           NULL,
	counter        BIGINT DEFAULT 1 NOT NULL,
	scope          TEXT             NULL,
	nonce          TEXT             NULL,
	created_unix   BIGINT           NULL,
	updated_unix   BIGINT           NULL,
	CONSTRAINT UQE_oauth2_grant_user_application
		UNIQUE (user_id, application_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_oauth2_grant_application_id
	ON gitea.oauth2_grant (application_id);

CREATE INDEX IDX_oauth2_grant_user_id
	ON gitea.oauth2_grant (user_id);
