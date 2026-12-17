CREATE TABLE gitea.issue_pin (
	id        BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id   BIGINT        NOT NULL,
	issue_id  BIGINT        NOT NULL,
	is_pull   TINYINT(1)    NOT NULL,
	pin_order INT DEFAULT 0 NULL,
	CONSTRAINT UQE_issue_pin_s
		UNIQUE (repo_id, issue_id))
	CHARSET = utf8mb4
	ROW_FORMAT = DYNAMIC;
