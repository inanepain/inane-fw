CREATE TABLE raid.areas (
	id              INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	fk_artefactsets INT UNSIGNED NOT NULL,
	area            VARCHAR(45)  NOT NULL,
	CONSTRAINT fk_areas_artefactsets
		FOREIGN KEY (fk_artefactsets) REFERENCES raid.artefactsets (id));

CREATE INDEX fk_areas_artefactsets_idx
	ON raid.areas (fk_artefactsets);
