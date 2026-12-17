CREATE TABLE gitea.project (
	id               BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	title            VARCHAR(255) NOT NULL,
	description      TEXT         NULL,
	owner_id         BIGINT       NULL,
	repo_id          BIGINT       NULL,
	creator_id       BIGINT       NOT NULL,
	is_closed        TINYINT(1)   NULL,
	board_type       INT UNSIGNED NULL,
	card_type        INT UNSIGNED NULL,
	type             INT UNSIGNED NULL,
	created_unix     BIGINT       NULL,
	updated_unix     BIGINT       NULL,
	closed_date_unix BIGINT       NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_project_created_unix
	ON gitea.project (created_unix);

CREATE INDEX IDX_project_is_closed
	ON gitea.project (is_closed);

CREATE INDEX IDX_project_owner_id
	ON gitea.project (owner_id);

CREATE INDEX IDX_project_repo_id
	ON gitea.project (repo_id);

CREATE INDEX IDX_project_title
	ON gitea.project (title);

CREATE INDEX IDX_project_updated_unix
	ON gitea.project (updated_unix);
