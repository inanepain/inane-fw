CREATE TABLE gitea.session (
	`key`  CHAR(16) NOT NULL
		PRIMARY KEY,
	data   BLOB     NULL,
	expiry BIGINT   NULL)
	ROW_FORMAT = DYNAMIC;
