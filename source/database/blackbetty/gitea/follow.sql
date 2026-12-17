CREATE TABLE gitea.follow (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	user_id      BIGINT NULL,
	follow_id    BIGINT NULL,
	created_unix BIGINT NULL,
	CONSTRAINT UQE_follow_follow
		UNIQUE (user_id, follow_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_follow_created_unix
	ON gitea.follow (created_unix);
