CREATE TABLE gitea.webauthn_credential (
	id               BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	name             VARCHAR(255)    NULL,
	lower_name       VARCHAR(255)    NULL,
	user_id          BIGINT          NULL,
	credential_id    VARBINARY(1024) NULL,
	public_key       BLOB            NULL,
	attestation_type VARCHAR(255)    NULL,
	aaguid           BLOB            NULL,
	sign_count       BIGINT          NULL,
	clone_warning    TINYINT(1)      NULL,
	created_unix     BIGINT          NULL,
	updated_unix     BIGINT          NULL,
	CONSTRAINT UQE_webauthn_credential_s
		UNIQUE (lower_name, user_id))
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_webauthn_credential_created_unix
	ON gitea.webauthn_credential (created_unix);

CREATE INDEX IDX_webauthn_credential_credential_id
	ON gitea.webauthn_credential (credential_id);

CREATE INDEX IDX_webauthn_credential_updated_unix
	ON gitea.webauthn_credential (updated_unix);

CREATE INDEX IDX_webauthn_credential_user_id
	ON gitea.webauthn_credential (user_id);
