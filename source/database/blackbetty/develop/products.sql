CREATE TABLE develop.products (
	id            INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	fk_categories INT UNSIGNED                       NOT NULL,
	name          VARCHAR(32)                        NOT NULL,
	description   TEXT                               NOT NULL,
	price         DECIMAL                            NOT NULL,
	details       JSON                               NULL COMMENT 'Any extra properties or information about the user.',
	created       DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT 'Creation date and time of the entity.',
	modified      TIMESTAMP                          NULL ON UPDATE CURRENT_TIMESTAMP COMMENT 'Date and time of the last time entity was modified.',
	deleted       TIMESTAMP                          NULL COMMENT 'Null if not delete else timestamp when entity was deleted.',
	CONSTRAINT fk_category
		FOREIGN KEY (fk_categories) REFERENCES develop.categories (id));

CREATE INDEX idx_created
	ON develop.products (created);

CREATE INDEX idx_deleted
	ON develop.products (deleted);

CREATE INDEX idx_fk_categories
	ON develop.products (fk_categories)
	COMMENT 'Index foreign key';

CREATE INDEX idx_name
	ON develop.products (name);

CREATE INDEX idx_price
	ON develop.products (price);
