CREATE TABLE gitea.project_issue (
	id               BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	issue_id         BIGINT           NULL,
	project_id       BIGINT           NULL,
	project_board_id BIGINT           NULL,
	sorting          BIGINT DEFAULT 0 NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_project_issue_issue_id
	ON gitea.project_issue (issue_id);

CREATE INDEX IDX_project_issue_project_board_id
	ON gitea.project_issue (project_board_id);

CREATE INDEX IDX_project_issue_project_id
	ON gitea.project_issue (project_id);
