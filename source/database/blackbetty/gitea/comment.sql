CREATE TABLE gitea.comment (
	id                 BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	type               INT              NULL,
	poster_id          BIGINT           NULL,
	original_author    VARCHAR(255)     NULL,
	original_author_id BIGINT           NULL,
	issue_id           BIGINT           NULL,
	label_id           BIGINT           NULL,
	old_project_id     BIGINT           NULL,
	project_id         BIGINT           NULL,
	old_milestone_id   BIGINT           NULL,
	milestone_id       BIGINT           NULL,
	time_id            BIGINT           NULL,
	assignee_id        BIGINT           NULL,
	removed_assignee   TINYINT(1)       NULL,
	assignee_team_id   BIGINT DEFAULT 0 NOT NULL,
	resolve_doer_id    BIGINT           NULL,
	old_title          VARCHAR(255)     NULL,
	new_title          VARCHAR(255)     NULL,
	old_ref            VARCHAR(255)     NULL,
	new_ref            VARCHAR(255)     NULL,
	dependent_issue_id BIGINT           NULL,
	commit_id          BIGINT           NULL,
	line               BIGINT           NULL,
	tree_path          VARCHAR(4000)    NULL,
	content            LONGTEXT         NULL,
	content_version    INT    DEFAULT 0 NOT NULL,
	patch              LONGTEXT         NULL,
	created_unix       BIGINT           NULL,
	updated_unix       BIGINT           NULL,
	commit_sha         VARCHAR(64)      NULL,
	review_id          BIGINT           NULL,
	invalidated        TINYINT(1)       NULL,
	ref_repo_id        BIGINT           NULL,
	ref_issue_id       BIGINT           NULL,
	ref_comment_id     BIGINT           NULL,
	ref_action         SMALLINT         NULL,
	ref_is_pull        TINYINT(1)       NULL,
	comment_meta_data  TEXT             NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_comment_created_unix
	ON gitea.comment (created_unix);

CREATE INDEX IDX_comment_dependent_issue_id
	ON gitea.comment (dependent_issue_id);

CREATE INDEX IDX_comment_issue_id
	ON gitea.comment (issue_id);

CREATE INDEX IDX_comment_poster_id
	ON gitea.comment (poster_id);

CREATE INDEX IDX_comment_ref_comment_id
	ON gitea.comment (ref_comment_id);

CREATE INDEX IDX_comment_ref_issue_id
	ON gitea.comment (ref_issue_id);

CREATE INDEX IDX_comment_ref_repo_id
	ON gitea.comment (ref_repo_id);

CREATE INDEX IDX_comment_review_id
	ON gitea.comment (review_id);

CREATE INDEX IDX_comment_type
	ON gitea.comment (type);

CREATE INDEX IDX_comment_updated_unix
	ON gitea.comment (updated_unix);
