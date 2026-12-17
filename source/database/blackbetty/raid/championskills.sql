CREATE TABLE raid.championskills (
	id           INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	fk_champions INT UNSIGNED                  NOT NULL,
	fk_skills    INT UNSIGNED                  NOT NULL,
	movename     VARCHAR(45)                   NULL,
	target       VARCHAR(45)  DEFAULT 'target' NOT NULL,
	duration     INT UNSIGNED DEFAULT '0'      NOT NULL,
	CONSTRAINT unique_champion_skill
		UNIQUE (fk_champions, fk_skills),
	CONSTRAINT fk_championskills_skills
		FOREIGN KEY (fk_skills) REFERENCES raid.skills (id));

CREATE INDEX fk_championskills_champions_idx
	ON raid.championskills (fk_champions);

CREATE INDEX fk_championskills_skills_idx
	ON raid.championskills (fk_skills);
