CREATE TABLE raid.logs (
	id               INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	priority         INT UNSIGNED NULL,
	priorityName     VARCHAR(10)  NULL,
	timestamp        DATETIME     NULL,
	message          TEXT         NULL,
	extra_route      VARCHAR(100) NULL,
	extra_user_id    INT UNSIGNED NULL,
	extra_session    VARCHAR(15)  NULL,
	extra_ip_address VARCHAR(20)  NULL,
	extra_file       VARCHAR(200) NULL,
	extra_line       INT UNSIGNED NULL,
	extra_class      VARCHAR(45)  NULL,
	extra_function   VARCHAR(50)  NULL,
	extra_options    LONGTEXT     NULL);
