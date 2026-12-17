CREATE TABLE gitea.hook_task (
	id               BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	hook_id          BIGINT        NULL,
	uuid             VARCHAR(255)  NULL,
	payload_content  LONGTEXT      NULL,
	payload_version  INT DEFAULT 1 NULL,
	event_type       VARCHAR(255)  NULL,
	is_delivered     TINYINT(1)    NULL,
	delivered        BIGINT        NULL,
	is_succeed       TINYINT(1)    NULL,
	request_content  LONGTEXT      NULL,
	response_content LONGTEXT      NULL,
	CONSTRAINT UQE_hook_task_uuid
		UNIQUE (uuid))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_hook_task_hook_id
	ON gitea.hook_task (hook_id);
