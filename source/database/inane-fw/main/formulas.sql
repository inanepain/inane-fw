CREATE TABLE formulas (
	name      VARCHAR                             NOT NULL
		PRIMARY KEY,
	"desc"    VARCHAR,
	version   VARCHAR,
	homepage  VARCHAR,
	installed BIGINT  DEFAULT 0                   NOT NULL,
	reviewed  BIGINT  DEFAULT 0                   NOT NULL,
	tags      VARCHAR DEFAULT ''                  NOT NULL,
	flag      BIGINT  DEFAULT 0                   NOT NULL,
	state     VARCHAR DEFAULT 'update'            NOT NULL,
	updated   BIGINT  DEFAULT unixepoch()         NOT NULL,
	modified  VARCHAR DEFAULT 'CURRENT_TIMESTAMP' NOT NULL);

CREATE INDEX idx_flag
	ON formulas (flag);

CREATE INDEX idx_installed
	ON formulas (installed);

CREATE INDEX idx_reviewed
	ON formulas (reviewed);

CREATE INDEX idx_tags
	ON formulas (tags);
