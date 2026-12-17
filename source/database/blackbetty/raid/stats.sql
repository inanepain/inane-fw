CREATE TABLE raid.stats (
	id           INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	fk_champions INT UNSIGNED             NOT NULL,
	type         INT UNSIGNED DEFAULT '1' NOT NULL,
	hp           INT UNSIGNED DEFAULT '0' NOT NULL,
	atk          INT UNSIGNED DEFAULT '0' NOT NULL,
	def          INT UNSIGNED DEFAULT '0' NOT NULL,
	spd          INT UNSIGNED DEFAULT '0' NOT NULL,
	crate        INT UNSIGNED DEFAULT '0' NOT NULL,
	cdmg         INT UNSIGNED DEFAULT '0' NOT NULL,
	resist       INT UNSIGNED DEFAULT '0' NOT NULL,
	acc          INT UNSIGNED DEFAULT '0' NOT NULL,
	CONSTRAINT idx_unique_fk_champions_type
		UNIQUE (fk_champions, type));

CREATE INDEX fk_stats_champions1_idx
	ON raid.stats (fk_champions);
