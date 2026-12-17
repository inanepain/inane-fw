CREATE TABLE gitea.user_badge (
	id       BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	badge_id BIGINT NULL,
	user_id  BIGINT NULL,
	CONSTRAINT UQE_user_badge_unique_user_badge
		UNIQUE (user_id, badge_id))
	ROW_FORMAT = DYNAMIC;
