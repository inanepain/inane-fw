CREATE TABLE gitea.pull_request (
	id                      BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	type                    INT                  NULL,
	status                  INT                  NULL,
	conflicted_files        TEXT                 NULL,
	commits_ahead           INT                  NULL,
	commits_behind          INT                  NULL,
	changed_protected_files TEXT                 NULL,
	issue_id                BIGINT               NULL,
	`index`                 BIGINT               NULL,
	head_repo_id            BIGINT               NULL,
	base_repo_id            BIGINT               NULL,
	head_branch             VARCHAR(255)         NULL,
	base_branch             VARCHAR(255)         NULL,
	merge_base              VARCHAR(64)          NULL,
	allow_maintainer_edit   TINYINT(1) DEFAULT 0 NOT NULL,
	has_merged              TINYINT(1)           NULL,
	merged_commit_id        VARCHAR(64)          NULL,
	merger_id               BIGINT               NULL,
	merged_unix             BIGINT               NULL,
	flow                    INT        DEFAULT 0 NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_pull_request_base_repo_id
	ON gitea.pull_request (base_repo_id);

CREATE INDEX IDX_pull_request_has_merged
	ON gitea.pull_request (has_merged);

CREATE INDEX IDX_pull_request_head_repo_id
	ON gitea.pull_request (head_repo_id);

CREATE INDEX IDX_pull_request_issue_id
	ON gitea.pull_request (issue_id);

CREATE INDEX IDX_pull_request_merged_unix
	ON gitea.pull_request (merged_unix);

CREATE INDEX IDX_pull_request_merger_id
	ON gitea.pull_request (merger_id);
