CREATE TABLE gitea.user (
	id                             BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	lower_name                     VARCHAR(255)                   NOT NULL,
	name                           VARCHAR(255)                   NOT NULL,
	full_name                      VARCHAR(255)                   NULL,
	email                          VARCHAR(255)                   NOT NULL,
	keep_email_private             TINYINT(1)                     NULL,
	email_notifications_preference VARCHAR(20)  DEFAULT 'enabled' NOT NULL,
	passwd                         VARCHAR(255)                   NOT NULL,
	passwd_hash_algo               VARCHAR(255) DEFAULT 'argon2'  NOT NULL,
	must_change_password           TINYINT(1)   DEFAULT 0         NOT NULL,
	login_type                     INT                            NULL,
	login_source                   BIGINT       DEFAULT 0         NOT NULL,
	login_name                     VARCHAR(255)                   NULL,
	type                           INT                            NULL,
	location                       VARCHAR(255)                   NULL,
	website                        VARCHAR(255)                   NULL,
	rands                          VARCHAR(32)                    NULL,
	salt                           VARCHAR(32)                    NULL,
	language                       VARCHAR(5)                     NULL,
	description                    VARCHAR(255)                   NULL,
	created_unix                   BIGINT                         NULL,
	updated_unix                   BIGINT                         NULL,
	last_login_unix                BIGINT                         NULL,
	last_repo_visibility           TINYINT(1)                     NULL,
	max_repo_creation              INT          DEFAULT -1        NOT NULL,
	is_active                      TINYINT(1)                     NULL,
	is_admin                       TINYINT(1)                     NULL,
	is_restricted                  TINYINT(1)   DEFAULT 0         NOT NULL,
	allow_git_hook                 TINYINT(1)                     NULL,
	allow_import_local             TINYINT(1)                     NULL,
	allow_create_organization      TINYINT(1)   DEFAULT 1         NULL,
	prohibit_login                 TINYINT(1)   DEFAULT 0         NOT NULL,
	avatar                         VARCHAR(2048)                  NOT NULL,
	avatar_email                   VARCHAR(255)                   NOT NULL,
	use_custom_avatar              TINYINT(1)                     NULL,
	num_followers                  INT                            NULL,
	num_following                  INT          DEFAULT 0         NOT NULL,
	num_stars                      INT                            NULL,
	num_repos                      INT                            NULL,
	num_teams                      INT                            NULL,
	num_members                    INT                            NULL,
	visibility                     INT          DEFAULT 0         NOT NULL,
	repo_admin_change_team_access  TINYINT(1)   DEFAULT 0         NOT NULL,
	diff_view_style                VARCHAR(255) DEFAULT ''        NOT NULL,
	theme                          VARCHAR(255) DEFAULT ''        NOT NULL,
	keep_activity_private          TINYINT(1)   DEFAULT 0         NOT NULL,
	CONSTRAINT UQE_user_lower_name
		UNIQUE (lower_name),
	CONSTRAINT UQE_user_name
		UNIQUE (name))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_user_created_unix
	ON gitea.user (created_unix);

CREATE INDEX IDX_user_is_active
	ON gitea.user (is_active);

CREATE INDEX IDX_user_last_login_unix
	ON gitea.user (last_login_unix);

CREATE INDEX IDX_user_updated_unix
	ON gitea.user (updated_unix);
