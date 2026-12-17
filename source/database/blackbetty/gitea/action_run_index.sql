CREATE TABLE gitea.action_run_index (
	group_id  BIGINT NOT NULL
		PRIMARY KEY,
	max_index BIGINT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_run_index_max_index
	ON gitea.action_run_index (max_index);
