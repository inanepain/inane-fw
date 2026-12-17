CREATE TABLE develop.formulas (
	name      VARCHAR(255) NOT NULL
		PRIMARY KEY,
	`desc`    VARCHAR(255) NULL,
	version   VARCHAR(255) NULL,
	homepage  VARCHAR(255) NULL,
	installed INT          NULL,
	reviewed  INT          NULL,
	tags      VARCHAR(255) NULL,
	flag      INT          NULL,
	state     VARCHAR(255) NULL,
	updated   INT          NULL,
	modified  TIME         NULL);
