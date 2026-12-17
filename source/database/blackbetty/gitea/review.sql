CREATE TABLE gitea.review (
	id                 BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	type               INT                  NULL,
	reviewer_id        BIGINT               NULL,
	reviewer_team_id   BIGINT     DEFAULT 0 NOT NULL,
	original_author    VARCHAR(255)         NULL,
	original_author_id BIGINT               NULL,
	issue_id           BIGINT               NULL,
	content            TEXT                 NULL,
	official           TINYINT(1) DEFAULT 0 NOT NULL,
	commit_id          VARCHAR(64)          NULL,
	stale              TINYINT(1) DEFAULT 0 NOT NULL,
	dismissed          TINYINT(1) DEFAULT 0 NOT NULL,
	created_unix       BIGINT               NULL,
	updated_unix       BIGINT               NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_review_created_unix
	ON gitea.review (created_unix);

CREATE INDEX IDX_review_issue_id
	ON gitea.review (issue_id);

CREATE INDEX IDX_review_reviewer_id
	ON gitea.review (reviewer_id);

CREATE INDEX IDX_review_updated_unix
	ON gitea.review (updated_unix);
