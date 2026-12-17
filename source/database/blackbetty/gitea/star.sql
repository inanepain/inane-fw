CREATE TABLE gitea.star (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	uid          BIGINT NULL,
	repo_id      BIGINT NULL,
	created_unix BIGINT NULL,
	CONSTRAINT UQE_star_s
		UNIQUE (uid, repo_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_star_created_unix
	ON gitea.star (created_unix);
