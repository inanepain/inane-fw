CREATE TABLE sakila.film_text (
	film_id     SMALLINT UNSIGNED NOT NULL
		PRIMARY KEY,
	title       VARCHAR(255)      NOT NULL,
	description TEXT              NULL);

CREATE FULLTEXT INDEX idx_title_description
	ON sakila.film_text (title, description);
