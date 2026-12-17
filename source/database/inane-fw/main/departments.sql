CREATE TABLE departments (
	id     BIGINT             NOT NULL,
	name   VARCHAR DEFAULT '' NOT NULL,
	"desc" VARCHAR DEFAULT '' NOT NULL);

CREATE UNIQUE INDEX departments_id_IDX
	ON departments (id);

ALTER TABLE departments
	ADD PRIMARY KEY (id);
