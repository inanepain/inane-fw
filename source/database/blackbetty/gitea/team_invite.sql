CREATE TABLE gitea.team_invite (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	token        VARCHAR(255) DEFAULT '' NOT NULL,
	inviter_id   BIGINT       DEFAULT 0  NOT NULL,
	org_id       BIGINT       DEFAULT 0  NOT NULL,
	team_id      BIGINT       DEFAULT 0  NOT NULL,
	email        VARCHAR(255) DEFAULT '' NOT NULL,
	created_unix BIGINT                  NULL,
	updated_unix BIGINT                  NULL,
	CONSTRAINT UQE_team_invite_team_mail
		UNIQUE (team_id, email))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_team_invite_created_unix
	ON gitea.team_invite (created_unix);

CREATE INDEX IDX_team_invite_org_id
	ON gitea.team_invite (org_id);

CREATE INDEX IDX_team_invite_team_id
	ON gitea.team_invite (team_id);

CREATE INDEX IDX_team_invite_token
	ON gitea.team_invite (token);

CREATE INDEX IDX_team_invite_updated_unix
	ON gitea.team_invite (updated_unix);
