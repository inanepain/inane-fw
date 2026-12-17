CREATE TABLE gitea.renamed_branch (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id      BIGINT       NOT NULL,
	`from`       VARCHAR(255) NULL,
	`to`         VARCHAR(255) NULL,
	created_unix BIGINT       NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_renamed_branch_repo_id
	ON gitea.renamed_branch (repo_id);
