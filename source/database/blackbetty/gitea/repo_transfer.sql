CREATE TABLE gitea.repo_transfer (
	id                       BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	doer_id                  BIGINT               NULL,
	recipient_id             BIGINT               NULL,
	repo_id                  BIGINT               NULL,
	team_i_ds                TEXT                 NULL,
	created_unix             BIGINT               NOT NULL,
	updated_unix             BIGINT               NOT NULL,
	recipient_access_granted TINYINT(1) DEFAULT 0 NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_repo_transfer_created_unix
	ON gitea.repo_transfer (created_unix);

CREATE INDEX IDX_repo_transfer_updated_unix
	ON gitea.repo_transfer (updated_unix);
