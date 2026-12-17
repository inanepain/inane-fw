CREATE TABLE gitea.language_stat (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id      BIGINT           NOT NULL,
	commit_id    VARCHAR(255)     NULL,
	is_primary   TINYINT(1)       NULL,
	language     VARCHAR(50)      NOT NULL,
	size         BIGINT DEFAULT 0 NOT NULL,
	created_unix BIGINT           NULL,
	CONSTRAINT UQE_language_stat_s
		UNIQUE (repo_id, language))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_language_stat_created_unix
	ON gitea.language_stat (created_unix);

CREATE INDEX IDX_language_stat_language
	ON gitea.language_stat (language);

CREATE INDEX IDX_language_stat_repo_id
	ON gitea.language_stat (repo_id);
