CREATE TABLE gitea.issue_index (
	group_id  BIGINT NOT NULL
		PRIMARY KEY,
	max_index BIGINT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_issue_index_max_index
	ON gitea.issue_index (max_index);
