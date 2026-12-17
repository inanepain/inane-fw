CREATE TABLE sakila.customer (
	customer_id SMALLINT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	store_id    TINYINT UNSIGNED                     NOT NULL,
	first_name  VARCHAR(45)                          NOT NULL,
	last_name   VARCHAR(45)                          NOT NULL,
	email       VARCHAR(50)                          NULL,
	address_id  SMALLINT UNSIGNED                    NOT NULL,
	active      TINYINT(1) DEFAULT 1                 NOT NULL,
	create_date DATETIME                             NOT NULL,
	last_update TIMESTAMP  DEFAULT CURRENT_TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT fk_customer_address
		FOREIGN KEY (address_id) REFERENCES sakila.address (address_id)
			ON UPDATE CASCADE,
	CONSTRAINT fk_customer_store
		FOREIGN KEY (store_id) REFERENCES sakila.store (store_id)
			ON UPDATE CASCADE);

CREATE INDEX idx_fk_address_id
	ON sakila.customer (address_id);

CREATE INDEX idx_fk_store_id
	ON sakila.customer (store_id);

CREATE INDEX idx_last_name
	ON sakila.customer (last_name);
