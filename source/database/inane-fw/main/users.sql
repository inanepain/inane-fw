CREATE TABLE users (
	id           INTEGER
		PRIMARY KEY AUTOINCREMENT,
	iddepartment INTEGER DEFAULT 1                                  NOT NULL,
	username     TEXT                                               NOT NULL,
	password     TEXT    DEFAULT '"chAng3M!"'                       NOT NULL,
	token        TEXT    DEFAULT 'ACMBMBDI77UJJ7CLNYIE62GRMORS52PN' NOT NULL,
	name         TEXT                                               NOT NULL,
	email        TEXT                                               NOT NULL,
	online       INT     DEFAULT 0                                  NOT NULL,
	role         TEXT    DEFAULT 'user'                             NOT NULL,
	groups       json    DEFAULT '["users"]'                        NOT NULL,
	rank         INTEGER DEFAULT 5                                  NOT NULL);
