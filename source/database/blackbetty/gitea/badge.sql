CREATE TABLE gitea.badge (
	id          BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	slug        VARCHAR(255) NULL,
	description VARCHAR(255) NULL,
	image_url   VARCHAR(255) NULL,
	CONSTRAINT UQE_badge_slug
		UNIQUE (slug))
	ROW_FORMAT = DYNAMIC;
