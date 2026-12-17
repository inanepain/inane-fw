CREATE TABLE gitea.action (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	user_id      BIGINT               NULL,
	op_type      INT                  NULL,
	act_user_id  BIGINT               NULL,
	repo_id      BIGINT               NULL,
	comment_id   BIGINT               NULL,
	is_deleted   TINYINT(1) DEFAULT 0 NOT NULL,
	ref_name     VARCHAR(255)         NULL,
	is_private   TINYINT(1) DEFAULT 0 NOT NULL,
	content      TEXT                 NULL,
	created_unix BIGINT               NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_action_au_c_u
	ON gitea.action (act_user_id, created_unix, user_id);

CREATE INDEX IDX_action_au_r_c_u_d
	ON gitea.action (act_user_id, repo_id, created_unix, user_id, is_deleted);

CREATE INDEX IDX_action_c_u
	ON gitea.action (user_id, is_deleted, created_unix);

CREATE INDEX IDX_action_c_u_d
	ON gitea.action (created_unix, user_id, is_deleted);

CREATE INDEX IDX_action_comment_id
	ON gitea.action (comment_id);

CREATE INDEX IDX_action_r_u_d
	ON gitea.action (repo_id, user_id, is_deleted);

CREATE INDEX IDX_action_user_id
	ON gitea.action (user_id);
