CREATE TABLE gitea.team_unit (
	id          BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	org_id      BIGINT NULL,
	team_id     BIGINT NULL,
	type        INT    NULL,
	access_mode INT    NULL,
	CONSTRAINT UQE_team_unit_s
		UNIQUE (team_id, type))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_team_unit_org_id
	ON gitea.team_unit (org_id);
