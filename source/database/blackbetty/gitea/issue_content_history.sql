CREATE TABLE gitea.issue_content_history (
	id               BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	poster_id        BIGINT     NULL,
	issue_id         BIGINT     NULL,
	comment_id       BIGINT     NULL,
	edited_unix      BIGINT     NULL,
	content_text     LONGTEXT   NULL,
	is_first_created TINYINT(1) NULL,
	is_deleted       TINYINT(1) NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_issue_content_history_comment_id
	ON gitea.issue_content_history (comment_id);

CREATE INDEX IDX_issue_content_history_edited_unix
	ON gitea.issue_content_history (edited_unix);

CREATE INDEX IDX_issue_content_history_issue_id
	ON gitea.issue_content_history (issue_id);
