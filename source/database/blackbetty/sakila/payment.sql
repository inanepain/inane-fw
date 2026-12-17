CREATE TABLE sakila.payment (
	payment_id   SMALLINT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	customer_id  SMALLINT UNSIGNED                   NOT NULL,
	staff_id     TINYINT UNSIGNED                    NOT NULL,
	rental_id    INT                                 NULL,
	amount       DECIMAL(5, 2)                       NOT NULL,
	payment_date DATETIME                            NOT NULL,
	last_update  TIMESTAMP DEFAULT CURRENT_TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT fk_payment_customer
		FOREIGN KEY (customer_id) REFERENCES sakila.customer (customer_id)
			ON UPDATE CASCADE,
	CONSTRAINT fk_payment_rental
		FOREIGN KEY (rental_id) REFERENCES sakila.rental (rental_id)
			ON UPDATE CASCADE ON DELETE SET NULL,
	CONSTRAINT fk_payment_staff
		FOREIGN KEY (staff_id) REFERENCES sakila.staff (staff_id)
			ON UPDATE CASCADE);

CREATE INDEX idx_fk_customer_id
	ON sakila.payment (customer_id);

CREATE INDEX idx_fk_staff_id
	ON sakila.payment (staff_id);
