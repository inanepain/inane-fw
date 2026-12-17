CREATE TABLE gitea.email_hash (
	hash      VARCHAR(64)  NOT NULL
		PRIMARY KEY,
	email     VARCHAR(255) NOT NULL,
	hash_type VARCHAR(16)  NOT NULL,
	CONSTRAINT UQE_email_hash_email_hashtype
		UNIQUE (email, hash_type))
	ROW_FORMAT = DYNAMIC;
