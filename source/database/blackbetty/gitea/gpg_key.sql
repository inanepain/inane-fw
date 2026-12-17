CREATE TABLE gitea.gpg_key (
	id                  BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	owner_id            BIGINT               NOT NULL,
	key_id              CHAR(16)             NOT NULL,
	primary_key_id      CHAR(16)             NULL,
	content             MEDIUMTEXT           NOT NULL,
	created_unix        BIGINT               NULL,
	expired_unix        BIGINT               NULL,
	added_unix          BIGINT               NULL,
	emails              TEXT                 NULL,
	verified            TINYINT(1) DEFAULT 0 NOT NULL,
	can_sign            TINYINT(1)           NULL,
	can_encrypt_comms   TINYINT(1)           NULL,
	can_encrypt_storage TINYINT(1)           NULL,
	can_certify         TINYINT(1)           NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_gpg_key_key_id
	ON gitea.gpg_key (key_id);

CREATE INDEX IDX_gpg_key_owner_id
	ON gitea.gpg_key (owner_id);
