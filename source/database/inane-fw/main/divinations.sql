CREATE TABLE divinations (
	id          BIGINT                    NOT NULL
		PRIMARY KEY,
	id_fortunes BIGINT                    NOT NULL,
	action      VARCHAR DEFAULT 'view'    NOT NULL,
	target      VARCHAR DEFAULT 'fortune' NOT NULL,
	created     TIMESTAMP                 NOT NULL);

CREATE INDEX idx_action
	ON divinations (action);

CREATE INDEX idx_action_target
	ON divinations (action, target);

CREATE INDEX idx_id_fortunes
	ON divinations (id_fortunes);

CREATE INDEX idx_target
	ON divinations (target);
