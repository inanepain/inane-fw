CREATE TABLE gitea.repo_license (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id      BIGINT                         NOT NULL,
	commit_id    VARCHAR(255)                   NULL,
	license      VARCHAR(255)                   NOT NULL,
	created_unix BIGINT                         NULL,
	updated_unix BIGINT                         NULL,
	license_path VARCHAR(255) DEFAULT 'LICENSE' NOT NULL,
	CONSTRAINT UQE_repo_license_path
		UNIQUE (repo_id, license, license_path))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_repo_license_created_unix
	ON gitea.repo_license (created_unix);

CREATE INDEX IDX_repo_license_updated_unix
	ON gitea.repo_license (updated_unix);
