CREATE TABLE gitea.system_setting (
	id            BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	setting_key   VARCHAR(255) NULL,
	setting_value TEXT         NULL,
	version       INT          NULL,
	created       BIGINT       NULL,
	updated       BIGINT       NULL,
	CONSTRAINT UQE_system_setting_setting_key
		UNIQUE (setting_key))
	ROW_FORMAT = DYNAMIC;
