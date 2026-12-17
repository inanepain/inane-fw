CREATE TABLE gitea.audit_event (
	id                BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	action            VARCHAR(255) NOT NULL,
	actor_id          BIGINT       NOT NULL,
	actor_name        VARCHAR(255) NULL,
	actor_credential  VARCHAR(255) NULL,
	impersonator_id   BIGINT       NULL,
	impersonator_name VARCHAR(255) NULL,
	scope_id          BIGINT       NOT NULL,
	scope_type        VARCHAR(255) NOT NULL,
	scope_name        VARCHAR(255) NULL,
	origin            VARCHAR(255) NOT NULL,
	message           VARCHAR(255) NULL,
	metadata          LONGTEXT     NULL,
	ip_address        VARCHAR(255) NULL,
	timestamp_unix    BIGINT       NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_audit_event_action
	ON gitea.audit_event (action);

CREATE INDEX IDX_audit_event_actor_id
	ON gitea.audit_event (actor_id);

CREATE INDEX IDX_audit_event_impersonator_id
	ON gitea.audit_event (impersonator_id);

CREATE INDEX IDX_audit_event_origin
	ON gitea.audit_event (origin);

CREATE INDEX IDX_audit_event_scope
	ON gitea.audit_event (scope_id, scope_type);

CREATE INDEX IDX_audit_event_scope_type
	ON gitea.audit_event (scope_type);

CREATE INDEX IDX_audit_event_timestamp_unix
	ON gitea.audit_event (timestamp_unix);
