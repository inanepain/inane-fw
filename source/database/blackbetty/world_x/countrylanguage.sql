CREATE TABLE world_x.countrylanguage (
	CountryCode CHAR(3)         DEFAULT ''  NOT NULL,
	Language    CHAR(30)        DEFAULT ''  NOT NULL,
	IsOfficial  ENUM ('T', 'F') DEFAULT 'F' NOT NULL,
	Percentage  DECIMAL(4, 1)   DEFAULT 0.0 NOT NULL,
	PRIMARY KEY (CountryCode, Language),
	CONSTRAINT countrylanguage_ibfk_1
		FOREIGN KEY (CountryCode) REFERENCES world_x.country (Code));

CREATE INDEX CountryCode
	ON world_x.countrylanguage (CountryCode);
