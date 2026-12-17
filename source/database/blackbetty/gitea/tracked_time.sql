CREATE TABLE gitea.tracked_time (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	issue_id     BIGINT               NULL,
	user_id      BIGINT               NULL,
	created_unix BIGINT               NULL,
	time         BIGINT               NOT NULL,
	deleted      TINYINT(1) DEFAULT 0 NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_tracked_time_issue_id
	ON gitea.tracked_time (issue_id);

CREATE INDEX IDX_tracked_time_user_id
	ON gitea.tracked_time (user_id);
