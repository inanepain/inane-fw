CREATE TABLE raid.factions (
	id        INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	code      VARCHAR(3)               NULL,
	faction   VARCHAR(30)              NULL,
	stage     INT UNSIGNED DEFAULT '0' NOT NULL COMMENT 'Faction Wars',
	stars     INT UNSIGNED DEFAULT '0' NOT NULL COMMENT 'Faction Wars',
	guardians JSON                     NULL COMMENT '{
	“r”:0,
	“e”:0,
	“l”:0
}')
	COMMENT 'Factions 2021 Now:
 - count: 13
 - stages: 21
 - stars: 63 (3 per stage)';
