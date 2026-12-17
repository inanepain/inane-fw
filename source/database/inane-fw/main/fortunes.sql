CREATE TABLE fortunes (
	id        BIGINT                            NOT NULL
		PRIMARY KEY,
	favourite BIGINT  DEFAULT 0                 NOT NULL,
	fortune   VARCHAR                           NOT NULL,
	views     BIGINT  DEFAULT 1                 NOT NULL,
	details   VARCHAR DEFAULT '{"category":[]}' NOT NULL,
	created   BIGINT                            NOT NULL,
	viewed    BIGINT  DEFAULT unixepoch()       NOT NULL);

CREATE INDEX idx_favourite
	ON fortunes (favourite);

CREATE INDEX idx_fortune
	ON fortunes (fortune);
