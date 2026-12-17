CREATE TABLE sakila.film_category (
	film_id     SMALLINT UNSIGNED                   NOT NULL,
	category_id TINYINT UNSIGNED                    NOT NULL,
	last_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (film_id, category_id),
	CONSTRAINT fk_film_category_category
		FOREIGN KEY (category_id) REFERENCES sakila.category (category_id)
			ON UPDATE CASCADE,
	CONSTRAINT fk_film_category_film
		FOREIGN KEY (film_id) REFERENCES sakila.film (film_id)
			ON UPDATE CASCADE);
