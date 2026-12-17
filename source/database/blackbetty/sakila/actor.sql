CREATE TABLE sakila.actor (
	actor_id    SMALLINT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	first_name  VARCHAR(45)                         NOT NULL,
	last_name   VARCHAR(45)                         NOT NULL,
	last_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL ON UPDATE CURRENT_TIMESTAMP);

CREATE INDEX idx_actor_last_name
	ON sakila.actor (last_name);
