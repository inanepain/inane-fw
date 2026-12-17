CREATE TABLE gitea.user_open_id (
	id     BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	uid    BIGINT               NOT NULL,
	uri    VARCHAR(255)         NOT NULL,
	`show` TINYINT(1) DEFAULT 0 NULL,
	CONSTRAINT UQE_user_open_id_uri
		UNIQUE (uri))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_user_open_id_uid
	ON gitea.user_open_id (uid);
