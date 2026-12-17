CREATE TABLE gitea.review_state (
	id            BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	user_id       BIGINT           NOT NULL,
	pull_id       BIGINT DEFAULT 0 NOT NULL,
	commit_sha    VARCHAR(64)      NOT NULL,
	updated_files LONGTEXT         NOT NULL,
	updated_unix  BIGINT           NULL,
	CONSTRAINT UQE_review_state_pull_commit_user
		UNIQUE (user_id, pull_id, commit_sha))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_review_state_pull_id
	ON gitea.review_state (pull_id);
