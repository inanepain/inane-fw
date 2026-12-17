CREATE TABLE gitea.org_user (
	id        BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	uid       BIGINT     NULL,
	org_id    BIGINT     NULL,
	is_public TINYINT(1) NULL,
	CONSTRAINT UQE_org_user_s
		UNIQUE (uid, org_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_org_user_is_public
	ON gitea.org_user (is_public);

CREATE INDEX IDX_org_user_org_id
	ON gitea.org_user (org_id);

CREATE INDEX IDX_org_user_uid
	ON gitea.org_user (uid);
