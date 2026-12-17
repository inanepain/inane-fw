CREATE TABLE raid.settings (
	name        VARCHAR(45)                         NOT NULL
		PRIMARY KEY,
	value       VARCHAR(45)                         NULL,
	description VARCHAR(200)                        NULL,
	modified    TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL ON UPDATE CURRENT_TIMESTAMP);
