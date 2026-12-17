CREATE TABLE gitea.deploy_key (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	key_id       BIGINT        NULL,
	repo_id      BIGINT        NULL,
	name         VARCHAR(255)  NULL,
	fingerprint  VARCHAR(255)  NULL,
	mode         INT DEFAULT 1 NOT NULL,
	created_unix BIGINT        NULL,
	updated_unix BIGINT        NULL,
	key_type     INT DEFAULT 1 NOT NULL,
	token_hash   VARCHAR(255)  NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_deploy_key_key_id
	ON gitea.deploy_key (key_id);

CREATE INDEX IDX_deploy_key_repo_id
	ON gitea.deploy_key (repo_id);

CREATE INDEX IDX_deploy_key_token_hash
	ON gitea.deploy_key (token_hash);
