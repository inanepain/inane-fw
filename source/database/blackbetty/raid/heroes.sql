CREATE TABLE raid.heroes (
	id          INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	fk_profiles INT UNSIGNED            NOT NULL,
	title       VARCHAR(35) DEFAULT '1' NOT NULL,
	levels      JSON                    NULL,
	attributes  JSON                    NULL,
	masteries   JSON                    NULL,
	books       JSON                    NULL,
	CONSTRAINT fk_heroes_profiles1
		FOREIGN KEY (fk_profiles) REFERENCES raid.profiles (id));

CREATE INDEX fk_heroes_profiles1_idx
	ON raid.heroes (fk_profiles);
