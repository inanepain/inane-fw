CREATE TABLE gitea.notice (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	type         INT      NULL,
	description  LONGTEXT NOT NULL,
	created_unix BIGINT   NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_notice_created_unix
	ON gitea.notice (created_unix);
