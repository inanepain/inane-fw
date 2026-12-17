CREATE TABLE gitea.oauth2_authorization_code (
	id                    BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	grant_id              BIGINT       NULL,
	code                  VARCHAR(255) NULL,
	code_challenge        VARCHAR(255) NULL,
	code_challenge_method VARCHAR(255) NULL,
	redirect_uri          VARCHAR(255) NULL,
	valid_until           BIGINT       NULL,
	CONSTRAINT UQE_oauth2_authorization_code_code
		UNIQUE (code))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_oauth2_authorization_code_valid_until
	ON gitea.oauth2_authorization_code (valid_until);
