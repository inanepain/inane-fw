CREATE TABLE raid.difficulties (
	id         INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	difficulty VARCHAR(45)  NOT NULL,
	energy     INT UNSIGNED NULL,
	energyboss INT UNSIGNED NULL);
