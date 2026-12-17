CREATE TABLE gitea.pull_auto_merge (
	id                        BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	pull_id                   BIGINT      NULL,
	doer_id                   BIGINT      NOT NULL,
	merge_style               VARCHAR(30) NULL,
	message                   LONGTEXT    NULL,
	created_unix              BIGINT      NULL,
	delete_branch_after_merge TINYINT(1)  NULL,
	merged_commit_id          VARCHAR(64) NULL,
	CONSTRAINT UQE_pull_auto_merge_pull_id
		UNIQUE (pull_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_pull_auto_merge_doer_id
	ON gitea.pull_auto_merge (doer_id);
