CREATE TABLE gitea.issue (
	id                 BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id            BIGINT               NULL,
	`index`            BIGINT               NULL,
	poster_id          BIGINT               NULL,
	original_author    VARCHAR(255)         NULL,
	original_author_id BIGINT               NULL,
	name               VARCHAR(255)         NULL,
	content            LONGTEXT             NULL,
	content_version    INT        DEFAULT 0 NOT NULL,
	milestone_id       BIGINT               NULL,
	priority           INT                  NULL,
	is_closed          TINYINT(1)           NULL,
	is_pull            TINYINT(1)           NULL,
	num_comments       INT                  NULL,
	ref                VARCHAR(255)         NULL,
	deadline_unix      BIGINT               NULL,
	created_unix       BIGINT               NULL,
	updated_unix       BIGINT               NULL,
	closed_unix        BIGINT               NULL,
	is_locked          TINYINT(1) DEFAULT 0 NOT NULL,
	time_estimate      BIGINT     DEFAULT 0 NOT NULL,
	CONSTRAINT UQE_issue_repo_index
		UNIQUE (repo_id, `index`))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_issue_closed_unix
	ON gitea.issue (closed_unix);

CREATE INDEX IDX_issue_created_unix
	ON gitea.issue (created_unix);

CREATE INDEX IDX_issue_deadline_unix
	ON gitea.issue (deadline_unix);

CREATE INDEX IDX_issue_milestone_id
	ON gitea.issue (milestone_id);

CREATE INDEX IDX_issue_original_author_id
	ON gitea.issue (original_author_id);

CREATE INDEX IDX_issue_poster_id
	ON gitea.issue (poster_id);

CREATE INDEX IDX_issue_repo_closed_pull
	ON gitea.issue (repo_id, is_closed, is_pull);

CREATE INDEX IDX_issue_updated_unix
	ON gitea.issue (updated_unix);
