CREATE TABLE gitea.team_repo (
	id      BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	org_id  BIGINT NULL,
	team_id BIGINT NULL,
	repo_id BIGINT NULL,
	CONSTRAINT UQE_team_repo_s
		UNIQUE (team_id, repo_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_team_repo_org_id
	ON gitea.team_repo (org_id);

CREATE INDEX IDX_team_repo_repo_id
	ON gitea.team_repo (repo_id);
