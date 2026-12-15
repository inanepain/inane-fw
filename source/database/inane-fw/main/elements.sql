CREATE TABLE elements (
	element VARCHAR              NOT NULL
		PRIMARY KEY,
	symbol  VARCHAR,
	traits  VARCHAR DEFAULT '[]' NOT NULL);
