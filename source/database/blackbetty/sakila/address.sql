CREATE TABLE sakila.address (
	address_id  SMALLINT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	address     VARCHAR(50)                         NOT NULL,
	address2    VARCHAR(50)                         NULL,
	district    VARCHAR(20)                         NOT NULL,
	city_id     SMALLINT UNSIGNED                   NOT NULL,
	postal_code VARCHAR(10)                         NULL,
	phone       VARCHAR(20)                         NOT NULL,
	location    GEOMETRY                            NOT NULL,
	last_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT fk_address_city
		FOREIGN KEY (city_id) REFERENCES sakila.city (city_id)
			ON UPDATE CASCADE);

CREATE INDEX idx_fk_city_id
	ON sakila.address (city_id);

CREATE SPATIAL INDEX idx_location
	ON sakila.address (location);
