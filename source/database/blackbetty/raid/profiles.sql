CREATE TABLE raid.profiles (
	id         INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	name       VARCHAR(35) NOT NULL,
	info       VARCHAR(8)  NULL,
	profile    JSON        NULL,
	attributes JSON        NULL,
	ratings    JSON        NULL,
	books      JSON        NULL,
	aura       JSON        NULL,
	CONSTRAINT name_UNIQUE
		UNIQUE (name));

CREATE INDEX info_idx
	ON raid.profiles (info);
