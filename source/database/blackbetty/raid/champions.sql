CREATE TABLE raid.champions (
	id             INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	fk_factions    INT UNSIGNED                                     NULL,
	fk_rarities    INT UNSIGNED                                     NULL,
	fk_affinities  INT UNSIGNED                                     NULL,
	fk_roles       INT UNSIGNED                                     NULL,
	own            INT UNSIGNED           DEFAULT '0'               NULL,
	favourite      INT UNSIGNED           DEFAULT '0'               NULL,
	name           VARCHAR(30)                                      NULL,
	rate_ayumi     INT UNSIGNED           DEFAULT '0'               NOT NULL,
	rate_hellhades DECIMAL(2, 1) UNSIGNED DEFAULT 0.0               NOT NULL,
	level          INT UNSIGNED           DEFAULT '1'               NOT NULL,
	stars          INT UNSIGNED           DEFAULT '0'               NULL,
	ascended       INT UNSIGNED           DEFAULT '0'               NULL,
	power          INT UNSIGNED           DEFAULT '0'               NULL,
	masteries      INT UNSIGNED           DEFAULT '0'               NULL,
	skill_count    INT UNSIGNED           DEFAULT '0'               NULL,
	skills_learnt  INT UNSIGNED           DEFAULT '0'               NULL,
	speed          INT UNSIGNED           DEFAULT '0'               NOT NULL,
	aoe            INT UNSIGNED           DEFAULT '0'               NULL,
	attackall      INT                    DEFAULT -1                NULL,
	tags           JSON                                             NULL,
	json_ayumi     JSON                                             NULL COMMENT 'Parsed JSON data from ayumi',
	aura           JSON                                             NULL,
	notes          TEXT                                             NULL,
	url_avatar     VARCHAR(100)           DEFAULT '0'               NOT NULL,
	url_champion   VARCHAR(100)           DEFAULT '0'               NOT NULL,
	area           VARCHAR(10)            DEFAULT ''                NULL,
	who            VARCHAR(25)            DEFAULT ''                NULL,
	what           VARCHAR(15)            DEFAULT ''                NULL,
	amount         VARCHAR(10)            DEFAULT ''                NULL,
	ratings        JSON                                             NULL,
	skills         JSON                                             NULL,
	gear           JSON                                             NULL,
	extra          JSON                                             NULL,
	url_mastery    VARCHAR(100)           DEFAULT '0'               NOT NULL,
	counter        INT                    DEFAULT 0                 NOT NULL,
	created        TIMESTAMP              DEFAULT CURRENT_TIMESTAMP NOT NULL,
	modified       TIMESTAMP              DEFAULT CURRENT_TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT fk_champions_affinities
		FOREIGN KEY (fk_affinities) REFERENCES raid.affinities (id),
	CONSTRAINT fk_champions_factions
		FOREIGN KEY (fk_factions) REFERENCES raid.factions (id),
	CONSTRAINT fk_champions_rarities
		FOREIGN KEY (fk_rarities) REFERENCES raid.rarities (id),
	CONSTRAINT fk_champions_roles
		FOREIGN KEY (fk_roles) REFERENCES raid.roles (id));

CREATE INDEX favourite_idx
	ON raid.champions (favourite);

CREATE INDEX fk_champions_affinities_idx
	ON raid.champions (fk_affinities);

CREATE INDEX fk_champions_factions_idx
	ON raid.champions (fk_factions);

CREATE INDEX fk_champions_rarities_idx
	ON raid.champions (fk_rarities);

CREATE INDEX fk_champions_roles_idx
	ON raid.champions (fk_roles);

CREATE INDEX own_idx
	ON raid.champions (own);

CREATE INDEX power_idx
	ON raid.champions (power);
