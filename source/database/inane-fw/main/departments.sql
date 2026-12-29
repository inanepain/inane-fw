CREATE TABLE departments (
	id   INTEGER         NOT NULL
		PRIMARY KEY AUTOINCREMENT,
	name TEXT DEFAULT "" NOT NULL,
	desc TEXT DEFAULT "" NOT NULL);

CREATE UNIQUE INDEX departments_id_IDX
	ON departments (id);
