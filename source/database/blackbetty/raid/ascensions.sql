CREATE TABLE raid.ascensions (
	id                INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	fk_rarities       INT UNSIGNED             NOT NULL,
	level             INT UNSIGNED DEFAULT '0' NULL,
	affinity_lesser   INT UNSIGNED DEFAULT '0' NULL,
	affinity_greater  INT UNSIGNED DEFAULT '0' NULL,
	affinity_superior INT UNSIGNED DEFAULT '0' NULL,
	arcane_lesser     INT UNSIGNED DEFAULT '0' NULL,
	arcane_greater    INT UNSIGNED DEFAULT '0' NULL,
	arcane_superior   INT UNSIGNED DEFAULT '0' NULL);

CREATE INDEX fk_ascensions_rarities1_idx
	ON raid.ascensions (fk_rarities);
