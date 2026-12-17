CREATE TABLE gitea.oauth2_application (
	id                           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	uid                          BIGINT               NULL,
	name                         VARCHAR(255)         NULL,
	client_id                    VARCHAR(255)         NULL,
	client_secret                VARCHAR(255)         NULL,
	confidential_client          TINYINT(1) DEFAULT 1 NOT NULL,
	skip_secondary_authorization TINYINT(1) DEFAULT 0 NOT NULL,
	redirect_uris                TEXT                 NULL,
	created_unix                 BIGINT               NULL,
	updated_unix                 BIGINT               NULL,
	CONSTRAINT UQE_oauth2_application_client_id
		UNIQUE (client_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_oauth2_application_created_unix
	ON gitea.oauth2_application (created_unix);

CREATE INDEX IDX_oauth2_application_uid
	ON gitea.oauth2_application (uid);

CREATE INDEX IDX_oauth2_application_updated_unix
	ON gitea.oauth2_application (updated_unix);
