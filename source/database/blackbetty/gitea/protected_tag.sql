CREATE TABLE gitea.protected_tag (
	id                  BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id             BIGINT       NULL,
	name_pattern        VARCHAR(255) NULL,
	allowlist_user_i_ds TEXT         NULL,
	allowlist_team_i_ds TEXT         NULL,
	created_unix        BIGINT       NULL,
	updated_unix        BIGINT       NULL)
	ROW_FORMAT = DYNAMIC;
