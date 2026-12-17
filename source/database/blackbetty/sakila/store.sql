CREATE TABLE sakila.store (
	store_id         TINYINT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	manager_staff_id TINYINT UNSIGNED                    NOT NULL,
	address_id       SMALLINT UNSIGNED                   NOT NULL,
	last_update      TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT idx_unique_manager
		UNIQUE (manager_staff_id),
	CONSTRAINT fk_store_address
		FOREIGN KEY (address_id) REFERENCES sakila.address (address_id)
			ON UPDATE CASCADE,
	CONSTRAINT fk_store_staff
		FOREIGN KEY (manager_staff_id) REFERENCES sakila.staff (staff_id)
			ON UPDATE CASCADE);

CREATE INDEX idx_fk_address_id
	ON sakila.store (address_id);
