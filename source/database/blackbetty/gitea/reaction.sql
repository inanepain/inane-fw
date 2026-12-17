CREATE TABLE gitea.reaction (
	id                 BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	type               VARCHAR(255)     NOT NULL,
	issue_id           BIGINT           NOT NULL,
	comment_id         BIGINT           NULL,
	user_id            BIGINT           NOT NULL,
	original_author_id BIGINT DEFAULT 0 NOT NULL,
	original_author    VARCHAR(255)     NULL,
	created_unix       BIGINT           NULL,
	CONSTRAINT UQE_reaction_s
		UNIQUE (type, issue_id, comment_id, user_id, original_author_id, original_author))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_reaction_comment_id
	ON gitea.reaction (comment_id);

CREATE INDEX IDX_reaction_created_unix
	ON gitea.reaction (created_unix);

CREATE INDEX IDX_reaction_issue_id
	ON gitea.reaction (issue_id);

CREATE INDEX IDX_reaction_original_author
	ON gitea.reaction (original_author);

CREATE INDEX IDX_reaction_original_author_id
	ON gitea.reaction (original_author_id);

CREATE INDEX IDX_reaction_type
	ON gitea.reaction (type);

CREATE INDEX IDX_reaction_user_id
	ON gitea.reaction (user_id);
