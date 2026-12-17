CREATE TABLE gitea.email_address (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	uid          BIGINT               NOT NULL,
	email        VARCHAR(255)         NOT NULL,
	lower_email  VARCHAR(255)         NOT NULL,
	is_activated TINYINT(1)           NULL,
	is_primary   TINYINT(1) DEFAULT 0 NOT NULL,
	CONSTRAINT UQE_email_address_email
		UNIQUE (email),
	CONSTRAINT UQE_email_address_lower_email
		UNIQUE (lower_email))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_email_address_uid
	ON gitea.email_address (uid);
