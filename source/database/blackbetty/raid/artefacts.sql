CREATE TABLE raid.artefacts (
	id              INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	fk_artefactsets INT UNSIGNED             NOT NULL,
	fk_rarities     INT UNSIGNED             NOT NULL,
	type            CHAR                     NULL,
	`rank`          INT UNSIGNED DEFAULT '6' NOT NULL,
	s0k             VARCHAR(8)               NULL,
	s0v             INT UNSIGNED             NULL,
	s0l             INT UNSIGNED DEFAULT '1' NOT NULL,
	s1k             VARCHAR(8)               NULL,
	s1v             INT UNSIGNED             NULL,
	s1l             INT UNSIGNED DEFAULT '0' NOT NULL,
	s2k             VARCHAR(8)               NULL,
	s2v             INT UNSIGNED             NULL,
	s2l             INT UNSIGNED DEFAULT '0' NOT NULL,
	s3k             VARCHAR(8)               NULL,
	s3v             INT UNSIGNED             NULL,
	s3l             INT UNSIGNED DEFAULT '0' NOT NULL,
	s4k             VARCHAR(8)               NULL,
	s4v             INT UNSIGNED             NULL,
	s4l             INT UNSIGNED DEFAULT '0' NOT NULL,
	CONSTRAINT fk_artefacts_artefactsets
		FOREIGN KEY (fk_artefactsets) REFERENCES raid.artefactsets (id),
	CONSTRAINT fk_artefacts_rarities
		FOREIGN KEY (fk_rarities) REFERENCES raid.rarities (id));

CREATE INDEX fk_artefacts_artefactsets_idx
	ON raid.artefacts (fk_artefactsets);

CREATE INDEX fk_artefacts_rarities_idx
	ON raid.artefacts (fk_rarities);
