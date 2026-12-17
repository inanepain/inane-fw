CREATE TABLE gitea.issue_user (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	uid          BIGINT     NULL,
	issue_id     BIGINT     NULL,
	is_read      TINYINT(1) NULL,
	is_mentioned TINYINT(1) NULL,
	CONSTRAINT UQE_issue_user_uid_to_issue
		UNIQUE (uid, issue_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_issue_user_issue_id
	ON gitea.issue_user (issue_id);

CREATE INDEX IDX_issue_user_uid
	ON gitea.issue_user (uid);
