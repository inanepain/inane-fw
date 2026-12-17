CREATE TABLE gitea.collaboration (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id      BIGINT        NOT NULL,
	user_id      BIGINT        NOT NULL,
	mode         INT DEFAULT 2 NOT NULL,
	created_unix BIGINT        NULL,
	updated_unix BIGINT        NULL,
	CONSTRAINT UQE_collaboration_s
		UNIQUE (repo_id, user_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_collaboration_created_unix
	ON gitea.collaboration (created_unix);

CREATE INDEX IDX_collaboration_repo_id
	ON gitea.collaboration (repo_id);

CREATE INDEX IDX_collaboration_updated_unix
	ON gitea.collaboration (updated_unix);

CREATE INDEX IDX_collaboration_user_id
	ON gitea.collaboration (user_id);
