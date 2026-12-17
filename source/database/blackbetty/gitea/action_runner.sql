CREATE TABLE gitea.action_runner (
	id                     BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	uuid                   CHAR(36)             NULL,
	name                   VARCHAR(255)         NULL,
	version                VARCHAR(64)          NULL,
	owner_id               BIGINT               NULL,
	repo_id                BIGINT               NULL,
	description            TEXT                 NULL,
	base                   INT                  NULL,
	repo_range             VARCHAR(255)         NULL,
	token_hash             VARCHAR(255)         NULL,
	token_salt             VARCHAR(255)         NULL,
	last_online            BIGINT               NULL,
	last_active            BIGINT               NULL,
	agent_labels           TEXT                 NULL,
	created                BIGINT               NULL,
	updated                BIGINT               NULL,
	deleted                BIGINT               NULL,
	ephemeral              TINYINT(1) DEFAULT 0 NOT NULL,
	is_disabled            TINYINT(1) DEFAULT 0 NOT NULL,
	has_cancelling_support TINYINT(1) DEFAULT 0 NOT NULL,
	CONSTRAINT UQE_action_runner_token_hash
		UNIQUE (token_hash),
	CONSTRAINT UQE_action_runner_uuid
		UNIQUE (uuid))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_runner_last_active
	ON gitea.action_runner (last_active);

CREATE INDEX IDX_action_runner_last_online
	ON gitea.action_runner (last_online);

CREATE INDEX IDX_action_runner_owner_id
	ON gitea.action_runner (owner_id);

CREATE INDEX IDX_action_runner_repo_id
	ON gitea.action_runner (repo_id);
