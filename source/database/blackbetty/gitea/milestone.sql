CREATE TABLE gitea.milestone (
	id                BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id           BIGINT       NULL,
	name              VARCHAR(255) NULL,
	content           TEXT         NULL,
	is_closed         TINYINT(1)   NULL,
	num_issues        INT          NULL,
	num_closed_issues INT          NULL,
	completeness      INT          NULL,
	created_unix      BIGINT       NULL,
	updated_unix      BIGINT       NULL,
	deadline_unix     BIGINT       NULL,
	closed_date_unix  BIGINT       NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_milestone_created_unix
	ON gitea.milestone (created_unix);

CREATE INDEX IDX_milestone_repo_id
	ON gitea.milestone (repo_id);

CREATE INDEX IDX_milestone_updated_unix
	ON gitea.milestone (updated_unix);
