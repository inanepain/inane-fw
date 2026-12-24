CREATE TABLE users (
	id           BIGINT
		PRIMARY KEY,
	iddepartment BIGINT  DEFAULT 1            NOT NULL,
	username     VARCHAR                      NOT NULL,
	password     VARCHAR DEFAULT '"chAng3M!"' NOT NULL,
	name         VARCHAR                      NOT NULL,
	email        VARCHAR                      NOT NULL,
	online       BIGINT  DEFAULT 0            NOT NULL,
	groups       VARCHAR DEFAULT '["users"]'  NOT NULL,
	rank         BIGINT  DEFAULT 5            NOT NULL,
	role         VARCHAR DEFAULT 'user'       NOT NULL
		CHECK (role IN ('user', 'admin')));
