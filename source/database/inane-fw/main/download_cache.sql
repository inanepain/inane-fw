CREATE TABLE download_cache (
	url     TEXT                          NOT NULL
		PRIMARY KEY,
	total   INTEGER DEFAULT 0             NOT NULL,
	created INTEGER DEFAULT (UNIXEPOCH()) NOT NULL);
