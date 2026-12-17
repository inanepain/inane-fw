CREATE TABLE gitea.action_scoped_workflow_source (
	id               BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	owner_id         BIGINT DEFAULT 0 NOT NULL,
	source_repo_id   BIGINT DEFAULT 0 NOT NULL,
	workflow_configs TEXT             NULL,
	created_unix     BIGINT           NULL,
	updated_unix     BIGINT           NULL,
	CONSTRAINT UQE_action_scoped_workflow_source_owner_repo
		UNIQUE (owner_id, source_repo_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_scoped_workflow_source_source_repo_id
	ON gitea.action_scoped_workflow_source (source_repo_id);
