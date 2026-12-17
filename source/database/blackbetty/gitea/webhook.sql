CREATE TABLE gitea.webhook (
	id                             BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id                        BIGINT                  NULL,
	owner_id                       BIGINT                  NULL,
	is_system_webhook              TINYINT(1)              NULL,
	url                            TEXT                    NULL,
	http_method                    VARCHAR(255)            NULL,
	content_type                   INT                     NULL,
	secret                         TEXT                    NULL,
	events                         TEXT                    NULL,
	is_active                      TINYINT(1)              NULL,
	type                           VARCHAR(16)             NULL,
	meta                           TEXT                    NULL,
	last_status                    INT                     NULL,
	header_authorization_encrypted TEXT                    NULL,
	created_unix                   BIGINT                  NULL,
	updated_unix                   BIGINT                  NULL,
	name                           VARCHAR(255) DEFAULT '' NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_webhook_created_unix
	ON gitea.webhook (created_unix);

CREATE INDEX IDX_webhook_is_active
	ON gitea.webhook (is_active);

CREATE INDEX IDX_webhook_owner_id
	ON gitea.webhook (owner_id);

CREATE INDEX IDX_webhook_repo_id
	ON gitea.webhook (repo_id);

CREATE INDEX IDX_webhook_updated_unix
	ON gitea.webhook (updated_unix);
