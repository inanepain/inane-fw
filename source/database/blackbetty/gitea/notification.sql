CREATE TABLE gitea.notification (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	user_id      BIGINT       NOT NULL,
	repo_id      BIGINT       NOT NULL,
	status       SMALLINT     NOT NULL,
	source       SMALLINT     NOT NULL,
	issue_id     BIGINT       NOT NULL,
	commit_id    VARCHAR(255) NULL,
	comment_id   BIGINT       NULL,
	updated_by   BIGINT       NOT NULL,
	created_unix BIGINT       NOT NULL,
	updated_unix BIGINT       NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_notification_idx_notification_commit_id
	ON gitea.notification (commit_id);

CREATE INDEX IDX_notification_idx_notification_issue_id
	ON gitea.notification (issue_id);

CREATE INDEX IDX_notification_idx_notification_repo_id
	ON gitea.notification (repo_id);

CREATE INDEX IDX_notification_idx_notification_source
	ON gitea.notification (source);

CREATE INDEX IDX_notification_idx_notification_status
	ON gitea.notification (status);

CREATE INDEX IDX_notification_idx_notification_updated_by
	ON gitea.notification (updated_by);

CREATE INDEX IDX_notification_idx_notification_user_id
	ON gitea.notification (user_id);

CREATE INDEX IDX_notification_u_s_uu
	ON gitea.notification (user_id, status, updated_unix);
