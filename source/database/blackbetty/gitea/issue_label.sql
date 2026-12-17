CREATE TABLE gitea.issue_label (
	id       BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	issue_id BIGINT NULL,
	label_id BIGINT NULL,
	CONSTRAINT UQE_issue_label_s
		UNIQUE (issue_id, label_id))
	ROW_FORMAT = DYNAMIC;
