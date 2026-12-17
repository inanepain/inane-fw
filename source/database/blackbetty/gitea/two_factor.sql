CREATE TABLE gitea.two_factor (
	id                 BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	uid                BIGINT       NULL,
	secret             VARCHAR(255) NULL,
	scratch_salt       VARCHAR(255) NULL,
	scratch_hash       VARCHAR(255) NULL,
	last_used_passcode VARCHAR(10)  NULL,
	created_unix       BIGINT       NULL,
	updated_unix       BIGINT       NULL,
	CONSTRAINT UQE_two_factor_uid
		UNIQUE (uid))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_two_factor_created_unix
	ON gitea.two_factor (created_unix);

CREATE INDEX IDX_two_factor_updated_unix
	ON gitea.two_factor (updated_unix);
