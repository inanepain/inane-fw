CREATE TABLE gitea.label (
	id                BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id           BIGINT        NULL,
	org_id            BIGINT        NULL,
	name              VARCHAR(255)  NULL,
	exclusive         TINYINT(1)    NULL,
	description       VARCHAR(255)  NULL,
	color             VARCHAR(7)    NULL,
	num_issues        INT           NULL,
	num_closed_issues INT           NULL,
	created_unix      BIGINT        NULL,
	updated_unix      BIGINT        NULL,
	archived_unix     BIGINT        NULL,
	exclusive_order   INT DEFAULT 0 NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_label_created_unix
	ON gitea.label (created_unix);

CREATE INDEX IDX_label_org_id
	ON gitea.label (org_id);

CREATE INDEX IDX_label_repo_id
	ON gitea.label (repo_id);

CREATE INDEX IDX_label_updated_unix
	ON gitea.label (updated_unix);
