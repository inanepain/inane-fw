CREATE TABLE gitea.action_artifact (
	id                   BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	run_id               BIGINT           NULL,
	runner_id            BIGINT           NULL,
	repo_id              BIGINT           NULL,
	owner_id             BIGINT           NULL,
	commit_sha           VARCHAR(255)     NULL,
	storage_path         VARCHAR(255)     NULL,
	file_size            BIGINT           NULL,
	file_compressed_size BIGINT           NULL,
	content_encoding     VARCHAR(255)     NULL,
	artifact_path        VARCHAR(255)     NULL,
	artifact_name        VARCHAR(255)     NULL,
	status               BIGINT           NULL,
	created_unix         BIGINT           NULL,
	updated_unix         BIGINT           NULL,
	expired_unix         BIGINT           NULL,
	run_attempt_id       BIGINT DEFAULT 0 NOT NULL,
	CONSTRAINT UQE_action_artifact_runid_attempt_name_path
		UNIQUE (run_id, run_attempt_id, artifact_path, artifact_name))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_artifact_artifact_name
	ON gitea.action_artifact (artifact_name);

CREATE INDEX IDX_action_artifact_artifact_path
	ON gitea.action_artifact (artifact_path);

CREATE INDEX IDX_action_artifact_expired_unix
	ON gitea.action_artifact (expired_unix);

CREATE INDEX IDX_action_artifact_repo_id
	ON gitea.action_artifact (repo_id);

CREATE INDEX IDX_action_artifact_run_attempt_id
	ON gitea.action_artifact (run_attempt_id);

CREATE INDEX IDX_action_artifact_run_id
	ON gitea.action_artifact (run_id);

CREATE INDEX IDX_action_artifact_status
	ON gitea.action_artifact (status);

CREATE INDEX IDX_action_artifact_updated_unix
	ON gitea.action_artifact (updated_unix);
