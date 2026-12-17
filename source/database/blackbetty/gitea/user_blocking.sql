CREATE TABLE gitea.user_blocking (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	blocker_id   BIGINT       NULL,
	blockee_id   BIGINT       NULL,
	note         VARCHAR(255) NULL,
	created_unix BIGINT       NULL,
	CONSTRAINT UQE_user_blocking_block
		UNIQUE (blocker_id, blockee_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_user_blocking_created_unix
	ON gitea.user_blocking (created_unix);
