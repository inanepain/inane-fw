CREATE TABLE sakila.city (
	city_id     SMALLINT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	city        VARCHAR(50)                         NOT NULL,
	country_id  SMALLINT UNSIGNED                   NOT NULL,
	last_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT fk_city_country
		FOREIGN KEY (country_id) REFERENCES sakila.country (country_id)
			ON UPDATE CASCADE);

CREATE INDEX idx_fk_country_id
	ON sakila.city (country_id);
