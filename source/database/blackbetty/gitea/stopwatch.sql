CREATE TABLE gitea.stopwatch (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	issue_id     BIGINT NULL,
	user_id      BIGINT NULL,
	created_unix BIGINT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_stopwatch_issue_id
	ON gitea.stopwatch (issue_id);

CREATE INDEX IDX_stopwatch_user_id
	ON gitea.stopwatch (user_id);
