CREATE TABLE sakila.film_actor (
	actor_id    SMALLINT UNSIGNED                   NOT NULL,
	film_id     SMALLINT UNSIGNED                   NOT NULL,
	last_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL ON UPDATE CURRENT_TIMESTAMP,
	PRIMARY KEY (actor_id, film_id),
	CONSTRAINT fk_film_actor_actor
		FOREIGN KEY (actor_id) REFERENCES sakila.actor (actor_id)
			ON UPDATE CASCADE,
	CONSTRAINT fk_film_actor_film
		FOREIGN KEY (film_id) REFERENCES sakila.film (film_id)
			ON UPDATE CASCADE);

CREATE INDEX idx_fk_film_id
	ON sakila.film_actor (film_id);
