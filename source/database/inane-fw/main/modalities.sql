CREATE TABLE modalities (
	modality    VARCHAR              NOT NULL
		PRIMARY KEY,
	title       VARCHAR,
	description VARCHAR,
	strengths   VARCHAR DEFAULT '[]' NOT NULL,
	challenges  VARCHAR DEFAULT '[]' NOT NULL,
	themes      VARCHAR DEFAULT '[]' NOT NULL,
	keywords    VARCHAR DEFAULT '[]' NOT NULL);

CREATE INDEX idx_challenges
	ON modalities (challenges);

CREATE INDEX idx_keywords
	ON modalities (keywords);

CREATE INDEX idx_strengths
	ON modalities (strengths);

CREATE INDEX idx_themes
	ON modalities (themes);
