CREATE TABLE world_x.city (
	ID          INT AUTO_INCREMENT
		PRIMARY KEY,
	Name        CHAR(35) DEFAULT '' NOT NULL,
	CountryCode CHAR(3)  DEFAULT '' NOT NULL,
	District    CHAR(20) DEFAULT '' NOT NULL,
	Info        JSON                NULL);
