CREATE TABLE gitea.team_user (
	id      BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	org_id  BIGINT NULL,
	team_id BIGINT NULL,
	uid     BIGINT NULL,
	CONSTRAINT UQE_team_user_s
		UNIQUE (team_id, uid))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_team_user_org_id
	ON gitea.team_user (org_id);

CREATE INDEX IDX_team_user_uid
	ON gitea.team_user (uid);
