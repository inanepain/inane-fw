CREATE TABLE download_cache (
	url     VARCHAR                    NOT NULL
		PRIMARY KEY,
	total   BIGINT DEFAULT 0           NOT NULL,
	created BIGINT DEFAULT unixepoch() NOT NULL);
