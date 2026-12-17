CREATE TABLE sakila.staff (
	staff_id    TINYINT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	first_name  VARCHAR(45)                          NOT NULL,
	last_name   VARCHAR(45)                          NOT NULL,
	address_id  SMALLINT UNSIGNED                    NOT NULL,
	picture     BLOB                                 NULL,
	email       VARCHAR(50)                          NULL,
	store_id    TINYINT UNSIGNED                     NOT NULL,
	active      TINYINT(1) DEFAULT 1                 NOT NULL,
	username    VARCHAR(16)                          NOT NULL,
	password    VARCHAR(40) COLLATE utf8mb4_bin      NULL,
	last_update TIMESTAMP  DEFAULT CURRENT_TIMESTAMP NOT NULL ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT fk_staff_address
		FOREIGN KEY (address_id) REFERENCES sakila.address (address_id)
			ON UPDATE CASCADE,
	CONSTRAINT fk_staff_store
		FOREIGN KEY (store_id) REFERENCES sakila.store (store_id)
			ON UPDATE CASCADE);

CREATE INDEX idx_fk_address_id
	ON sakila.staff (address_id);

CREATE INDEX idx_fk_store_id
	ON sakila.staff (store_id);
