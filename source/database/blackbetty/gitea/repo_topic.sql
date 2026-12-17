CREATE TABLE gitea.repo_topic (
	repo_id  BIGINT NOT NULL,
	topic_id BIGINT NOT NULL,
	PRIMARY KEY (repo_id, topic_id))
	ROW_FORMAT = DYNAMIC;
