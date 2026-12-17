CREATE TABLE gitea.issue_watch (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	user_id      BIGINT     NOT NULL,
	issue_id     BIGINT     NOT NULL,
	is_watching  TINYINT(1) NOT NULL,
	created_unix BIGINT     NOT NULL,
	updated_unix BIGINT     NOT NULL,
	CONSTRAINT UQE_issue_watch_watch
		UNIQUE (user_id, issue_id))
	ROW_FORMAT = DYNAMIC;
