CREATE TABLE sakila.film (
	film_id              SMALLINT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	title                VARCHAR(128)                                                            NOT NULL,
	description          TEXT                                                                    NULL,
	release_year         YEAR                                                                    NULL,
	language_id          TINYINT UNSIGNED                                                        NOT NULL,
	original_language_id TINYINT UNSIGNED                                                        NULL,
	rental_duration      TINYINT UNSIGNED                        DEFAULT '3'                     NOT NULL,
	rental_rate          DECIMAL(4, 2)                           DEFAULT 4.99                    NOT NULL,
	length               SMALLINT UNSIGNED                                                       NULL,
	replacement_cost     DECIMAL(5, 2)                           DEFAULT 19.99                   NOT NULL,
	rating               ENUM ('G', 'PG', 'PG-13', 'R', 'NC-17') DEFAULT 'G'                     NULL,
	special_features     SET ('Trailers', 'Commentaries', 'Deleted Scenes', 'Behind the Scenes') NULL,
	last_update          TIMESTAMP                               DEFAULT CURRENT_TIMESTAMP       NOT NULL ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT fk_film_language
		FOREIGN KEY (language_id) REFERENCES sakila.language (language_id)
			ON UPDATE CASCADE,
	CONSTRAINT fk_film_language_original
		FOREIGN KEY (original_language_id) REFERENCES sakila.language (language_id)
			ON UPDATE CASCADE);

CREATE INDEX idx_fk_language_id
	ON sakila.film (language_id);

CREATE INDEX idx_fk_original_language_id
	ON sakila.film (original_language_id);

CREATE INDEX idx_title
	ON sakila.film (title);
