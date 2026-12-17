CREATE TABLE gitea.user_redirect (
	id               BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	lower_name       VARCHAR(255) NOT NULL,
	redirect_user_id BIGINT       NULL,
	CONSTRAINT UQE_user_redirect_s
		UNIQUE (lower_name))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_user_redirect_lower_name
	ON gitea.user_redirect (lower_name);
