CREATE TABLE sakila.inventory (
	inventory_id MEDIUMINT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	film_id      SMALLINT UNSIGNED                   NOT NULL,
	store_id     TINYINT UNSIGNED                    NOT NULL,
	last_update  TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT fk_inventory_film
		FOREIGN KEY (film_id) REFERENCES sakila.film (film_id)
			ON UPDATE CASCADE,
	CONSTRAINT fk_inventory_store
		FOREIGN KEY (store_id) REFERENCES sakila.store (store_id)
			ON UPDATE CASCADE);

CREATE INDEX idx_fk_film_id
	ON sakila.inventory (film_id);

CREATE INDEX idx_store_id_film_id
	ON sakila.inventory (store_id, film_id);
