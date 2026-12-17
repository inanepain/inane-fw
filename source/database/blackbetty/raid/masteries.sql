CREATE TABLE raid.masteries (
	id          INT UNSIGNED             NOT NULL
		PRIMARY KEY,
	mkid        INT UNSIGNED DEFAULT '0' NOT NULL,
	number      INT UNSIGNED             NULL,
	tier        INT UNSIGNED             NULL,
	type        VARCHAR(10)              NULL,
	img         VARCHAR(50)              NULL,
	mastery     VARCHAR(25)              NULL,
	description TEXT                     NULL);
