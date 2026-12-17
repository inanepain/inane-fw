CREATE TABLE gitea.package_property (
	id       BIGINT AUTO_INCREMENT
		PRIMARY KEY,
	ref_type BIGINT       NOT NULL,
	ref_id   BIGINT       NOT NULL,
	name     VARCHAR(255) NOT NULL,
	value    LONGTEXT     NOT NULL)
	ROW_FORMAT = DYNAMIC;

CREATE INDEX IDX_package_property_ref_id_name
	ON gitea.package_property (ref_id, name);
