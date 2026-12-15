CREATE TABLE starsigns (
	starsign VARCHAR              NOT NULL
		PRIMARY KEY,
	symbol   VARCHAR,
	start    VARCHAR,
	"end"    VARCHAR,
	element  VARCHAR,
	modality VARCHAR,
	traits   VARCHAR DEFAULT '[]' NOT NULL);

CREATE INDEX idx_element
	ON starsigns (element);

CREATE INDEX idx_end
	ON starsigns ("end");

CREATE INDEX idx_modality
	ON starsigns (modality);

CREATE INDEX idx_start
	ON starsigns (start);

CREATE INDEX idx_traits
	ON starsigns (traits);
