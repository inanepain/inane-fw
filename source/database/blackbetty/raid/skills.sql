CREATE TABLE raid.skills (
	id          INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	fk_types    INT UNSIGNED             NOT NULL,
	fk_skills   INT UNSIGNED             NULL COMMENT 'Link back to a primary skill, of which this is a more potent version.
E.G.: Decrease Defence 60% would have a link back to Decrease Defence 30%.',
	skill       VARCHAR(30)              NOT NULL,
	description TEXT                     NULL,
	state       INT UNSIGNED DEFAULT '0' NOT NULL,
	CONSTRAINT fk_skills_skills
		FOREIGN KEY (fk_skills) REFERENCES raid.skills (id),
	CONSTRAINT fk_skills_types
		FOREIGN KEY (fk_types) REFERENCES raid.types (id));

CREATE INDEX fk_skills_skills_idx
	ON raid.skills (fk_skills);

CREATE INDEX fk_skills_types_idx
	ON raid.skills (fk_types);
