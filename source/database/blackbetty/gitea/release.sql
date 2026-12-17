CREATE TABLE gitea.`release` (
	id                 BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	repo_id            BIGINT               NULL,
	publisher_id       BIGINT               NULL,
	tag_name           VARCHAR(255)         NULL,
	original_author    VARCHAR(255)         NULL,
	original_author_id BIGINT               NULL,
	lower_tag_name     VARCHAR(255)         NULL,
	target             VARCHAR(255)         NULL,
	title              VARCHAR(255)         NULL,
	sha1               VARCHAR(64)          NULL,
	num_commits        BIGINT               NULL,
	note               TEXT                 NULL,
	is_draft           TINYINT(1) DEFAULT 0 NOT NULL,
	is_prerelease      TINYINT(1) DEFAULT 0 NOT NULL,
	is_tag             TINYINT(1) DEFAULT 0 NOT NULL,
	created_unix       BIGINT               NULL,
	published_unix     BIGINT     DEFAULT 0 NOT NULL,
	CONSTRAINT UQE_release_n
		UNIQUE (repo_id, tag_name))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_release_created_unix
	ON gitea.`release` (created_unix);

CREATE INDEX IDX_release_original_author_id
	ON gitea.`release` (original_author_id);

CREATE INDEX IDX_release_publisher_id
	ON gitea.`release` (publisher_id);

CREATE INDEX IDX_release_repo_id
	ON gitea.`release` (repo_id);

CREATE INDEX IDX_release_sha1
	ON gitea.`release` (sha1);

CREATE INDEX IDX_release_tag_name
	ON gitea.`release` (tag_name);
