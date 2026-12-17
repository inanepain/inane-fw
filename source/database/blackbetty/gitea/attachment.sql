CREATE TABLE gitea.attachment (
	id             BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	uuid           VARCHAR(40)      NULL,
	repo_id        BIGINT           NULL,
	issue_id       BIGINT           NULL,
	release_id     BIGINT           NULL,
	uploader_id    BIGINT DEFAULT 0 NULL,
	comment_id     BIGINT           NULL,
	name           VARCHAR(255)     NULL,
	download_count BIGINT DEFAULT 0 NULL,
	size           BIGINT DEFAULT 0 NULL,
	created_unix   BIGINT           NULL,
	CONSTRAINT UQE_attachment_uuid
		UNIQUE (uuid))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_attachment_comment_id
	ON gitea.attachment (comment_id);

CREATE INDEX IDX_attachment_issue_id
	ON gitea.attachment (issue_id);

CREATE INDEX IDX_attachment_release_id
	ON gitea.attachment (release_id);

CREATE INDEX IDX_attachment_repo_id
	ON gitea.attachment (repo_id);

CREATE INDEX IDX_attachment_uploader_id
	ON gitea.attachment (uploader_id);
