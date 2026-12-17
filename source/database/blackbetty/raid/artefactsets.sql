CREATE TABLE raid.artefactsets (
	id          INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	artefactset VARCHAR(45)              NOT NULL,
	description TEXT                     NULL,
	setsize     INT UNSIGNED DEFAULT '2' NOT NULL);
