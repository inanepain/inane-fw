CREATE TABLE world_x.country (
	Code    CHAR(3)  DEFAULT '' NOT NULL
		PRIMARY KEY,
	Name    CHAR(52) DEFAULT '' NOT NULL,
	Capital INT                 NULL,
	Code2   CHAR(2)  DEFAULT '' NOT NULL);
