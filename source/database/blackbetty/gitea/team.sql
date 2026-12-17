CREATE TABLE gitea.team (
	id                        BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	org_id                    BIGINT               NULL,
	lower_name                VARCHAR(255)         NULL,
	name                      VARCHAR(255)         NULL,
	description               VARCHAR(255)         NULL,
	authorize                 INT                  NULL,
	num_repos                 INT                  NULL,
	num_members               INT                  NULL,
	includes_all_repositories TINYINT(1) DEFAULT 0 NOT NULL,
	can_create_org_repo       TINYINT(1) DEFAULT 0 NOT NULL,
	visibility                INT        DEFAULT 2 NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_team_org_id
	ON gitea.team (org_id);
