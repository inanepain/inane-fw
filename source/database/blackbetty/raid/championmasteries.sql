CREATE TABLE raid.championmasteries (
	id           INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	fk_champions INT UNSIGNED             NOT NULL,
	fk_masteries INT UNSIGNED             NOT NULL,
	`default`    INT UNSIGNED DEFAULT '0' NOT NULL,
	enabled      INT UNSIGNED DEFAULT '0' NOT NULL,
	CONSTRAINT fk_championmasteries_masteries
		FOREIGN KEY (fk_masteries) REFERENCES raid.masteries (id));

CREATE INDEX fk_championmasteries_champions_idx
	ON raid.championmasteries (fk_champions);

CREATE INDEX fk_championmasteries_masteries_idx
	ON raid.championmasteries (fk_masteries);
