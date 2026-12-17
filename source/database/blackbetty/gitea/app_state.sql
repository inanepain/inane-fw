CREATE TABLE gitea.app_state (
	id       VARCHAR(200) NOT NULL
		PRIMARY KEY,
	revision BIGINT       NULL,
	content  LONGTEXT     NULL)
	ROW_FORMAT = DYNAMIC;
