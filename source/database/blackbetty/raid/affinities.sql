CREATE TABLE raid.affinities (
	id       INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	code     TEXT NOT NULL,
	affinity TEXT NOT NULL,
	colour   TEXT NOT NULL,
	beats    TEXT NULL,
	weak     TEXT NULL COMMENT 'Penalty Affinity');
