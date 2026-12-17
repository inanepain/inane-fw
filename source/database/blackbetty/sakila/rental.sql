CREATE TABLE sakila.rental (
	rental_id    INT AUTO_INCREMENT
		PRIMARY KEY,
	rental_date  DATETIME                            NOT NULL,
	inventory_id MEDIUMINT UNSIGNED                  NOT NULL,
	customer_id  SMALLINT UNSIGNED                   NOT NULL,
	return_date  DATETIME                            NULL,
	staff_id     TINYINT UNSIGNED                    NOT NULL,
	last_update  TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT rental_date
		UNIQUE (rental_date, inventory_id, customer_id),
	CONSTRAINT fk_rental_customer
		FOREIGN KEY (customer_id) REFERENCES sakila.customer (customer_id)
			ON UPDATE CASCADE,
	CONSTRAINT fk_rental_inventory
		FOREIGN KEY (inventory_id) REFERENCES sakila.inventory (inventory_id)
			ON UPDATE CASCADE,
	CONSTRAINT fk_rental_staff
		FOREIGN KEY (staff_id) REFERENCES sakila.staff (staff_id)
			ON UPDATE CASCADE);

CREATE INDEX idx_fk_customer_id
	ON sakila.rental (customer_id);

CREATE INDEX idx_fk_inventory_id
	ON sakila.rental (inventory_id);

CREATE INDEX idx_fk_staff_id
	ON sakila.rental (staff_id);
