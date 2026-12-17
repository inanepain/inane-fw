CREATE TABLE gitea.issue_assignees (
	id          BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	assignee_id BIGINT NULL,
	issue_id    BIGINT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_issue_assignees_assignee_id
	ON gitea.issue_assignees (assignee_id);

CREATE INDEX IDX_issue_assignees_issue_id
	ON gitea.issue_assignees (issue_id);
