CREATE TABLE gitea.topic (
	id           BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	name         VARCHAR(50) NULL,
	repo_count   INT         NULL,
	created_unix BIGINT      NULL,
	updated_unix BIGINT      NULL,
	CONSTRAINT UQE_topic_name
		UNIQUE (name))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_topic_created_unix
	ON gitea.topic (created_unix);

CREATE INDEX IDX_topic_updated_unix
	ON gitea.topic (updated_unix);
