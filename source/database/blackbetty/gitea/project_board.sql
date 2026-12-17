CREATE TABLE gitea.project_board (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	title        VARCHAR(255)         NULL,
	`default`    TINYINT(1) DEFAULT 0 NOT NULL,
	sorting      INT        DEFAULT 0 NOT NULL,
	color        VARCHAR(7)           NULL,
	project_id   BIGINT               NOT NULL,
	creator_id   BIGINT               NOT NULL,
	created_unix BIGINT               NULL,
	updated_unix BIGINT               NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_project_board_created_unix
	ON gitea.project_board (created_unix);

CREATE INDEX IDX_project_board_project_id
	ON gitea.project_board (project_id);

CREATE INDEX IDX_project_board_updated_unix
	ON gitea.project_board (updated_unix);
