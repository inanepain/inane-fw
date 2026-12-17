CREATE TABLE gitea.user_setting (
	id            BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	user_id       BIGINT       NULL,
	setting_key   VARCHAR(255) NULL,
	setting_value TEXT         NULL,
	CONSTRAINT UQE_user_setting_key_userid
		UNIQUE (user_id, setting_key))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_user_setting_setting_key
	ON gitea.user_setting (setting_key);

CREATE INDEX IDX_user_setting_user_id
	ON gitea.user_setting (user_id);
