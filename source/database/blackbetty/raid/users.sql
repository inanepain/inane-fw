CREATE TABLE raid.users (
	id        INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	token     VARCHAR(20)                         NULL,
	email     VARCHAR(40)                         NOT NULL,
	password  VARCHAR(128)                        NOT NULL,
	firstname VARCHAR(45)                         NULL,
	lastname  VARCHAR(45)                         NULL,
	state     INT       DEFAULT 1                 NOT NULL COMMENT '0 = inactive, 1 = active',
	created   TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
	modified  TIMESTAMP DEFAULT CURRENT_TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT token_UNIQUE
		UNIQUE (token));
