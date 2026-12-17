CREATE TABLE raid.stages (
	id              INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	fk_difficulties INT UNSIGNED NOT NULL,
	fk_areas        INT UNSIGNED NOT NULL,
	stage           INT UNSIGNED NOT NULL,
	xp              INT UNSIGNED NULL,
	silver          INT UNSIGNED NULL,
	CONSTRAINT fk_stages_areas1
		FOREIGN KEY (fk_areas) REFERENCES raid.areas (id),
	CONSTRAINT fk_stages_difficulties1
		FOREIGN KEY (fk_difficulties) REFERENCES raid.difficulties (id));

CREATE INDEX fk_stages_areas1_idx
	ON raid.stages (fk_areas);

CREATE INDEX fk_stages_difficulties1_idx
	ON raid.stages (fk_difficulties);
