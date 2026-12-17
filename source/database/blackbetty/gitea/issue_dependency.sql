CREATE TABLE gitea.issue_dependency (
	id            BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	user_id       BIGINT NOT NULL,
	issue_id      BIGINT NOT NULL,
	dependency_id BIGINT NOT NULL,
	created_unix  BIGINT NULL,
	updated_unix  BIGINT NULL,
	CONSTRAINT UQE_issue_dependency_issue_dependency
		UNIQUE (issue_id, dependency_id))
	ROW_FORMAT = DYNAMIC;
