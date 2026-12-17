CREATE TABLE gitea.repository (
	id                                    BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	owner_id                              BIGINT                    NULL,
	owner_name                            VARCHAR(255)              NULL,
	lower_name                            VARCHAR(255)              NOT NULL,
	name                                  VARCHAR(255)              NOT NULL,
	description                           TEXT                      NULL,
	website                               VARCHAR(2048)             NULL,
	original_service_type                 INT                       NULL,
	original_url                          VARCHAR(2048)             NULL,
	default_branch                        VARCHAR(255)              NULL,
	default_wiki_branch                   VARCHAR(255)              NULL,
	num_watches                           INT                       NULL,
	num_stars                             INT                       NULL,
	num_forks                             INT                       NULL,
	num_issues                            INT                       NULL,
	num_closed_issues                     INT                       NULL,
	num_pulls                             INT                       NULL,
	num_closed_pulls                      INT                       NULL,
	num_milestones                        INT        DEFAULT 0      NOT NULL,
	num_closed_milestones                 INT        DEFAULT 0      NOT NULL,
	num_projects                          INT        DEFAULT 0      NOT NULL,
	num_closed_projects                   INT        DEFAULT 0      NOT NULL,
	num_action_runs                       INT        DEFAULT 0      NOT NULL,
	num_closed_action_runs                INT        DEFAULT 0      NOT NULL,
	is_private                            TINYINT(1)                NULL,
	is_empty                              TINYINT(1)                NULL,
	is_archived                           TINYINT(1)                NULL,
	is_mirror                             TINYINT(1)                NULL,
	status                                INT        DEFAULT 0      NOT NULL,
	is_fork                               TINYINT(1) DEFAULT 0      NOT NULL,
	fork_id                               BIGINT                    NULL,
	is_template                           TINYINT(1) DEFAULT 0      NOT NULL,
	template_id                           BIGINT                    NULL,
	size                                  BIGINT     DEFAULT 0      NOT NULL,
	git_size                              BIGINT     DEFAULT 0      NOT NULL,
	lfs_size                              BIGINT     DEFAULT 0      NOT NULL,
	is_fsck_enabled                       TINYINT(1) DEFAULT 1      NOT NULL,
	close_issues_via_commit_in_any_branch TINYINT(1) DEFAULT 0      NOT NULL,
	topics                                TEXT                      NULL,
	object_format_name                    VARCHAR(6) DEFAULT 'sha1' NOT NULL,
	trust_model                           INT                       NULL,
	avatar                                VARCHAR(64)               NULL,
	created_unix                          BIGINT                    NULL,
	updated_unix                          BIGINT                    NULL,
	archived_unix                         BIGINT     DEFAULT 0      NULL,
	CONSTRAINT UQE_repository_s
		UNIQUE (owner_id, lower_name))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_repository_created_unix
	ON gitea.repository (created_unix);

CREATE INDEX IDX_repository_fork_id
	ON gitea.repository (fork_id);

CREATE INDEX IDX_repository_is_archived
	ON gitea.repository (is_archived);

CREATE INDEX IDX_repository_is_empty
	ON gitea.repository (is_empty);

CREATE INDEX IDX_repository_is_fork
	ON gitea.repository (is_fork);

CREATE INDEX IDX_repository_is_mirror
	ON gitea.repository (is_mirror);

CREATE INDEX IDX_repository_is_private
	ON gitea.repository (is_private);

CREATE INDEX IDX_repository_is_template
	ON gitea.repository (is_template);

CREATE INDEX IDX_repository_lower_name
	ON gitea.repository (lower_name);

CREATE INDEX IDX_repository_name
	ON gitea.repository (name);

CREATE INDEX IDX_repository_original_service_type
	ON gitea.repository (original_service_type);

CREATE INDEX IDX_repository_owner_id
	ON gitea.repository (owner_id);

CREATE INDEX IDX_repository_template_id
	ON gitea.repository (template_id);

CREATE INDEX IDX_repository_updated_unix
	ON gitea.repository (updated_unix);
