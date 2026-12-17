CREATE DEFINER = root@localhost TRIGGER develop.templates_BEFORE_INSERT
	BEFORE INSERT
	ON develop.templates
	FOR EACH ROW
BEGIN
	IF NEW.id IS NULL OR NOT IS_UUID(NEW.id) THEN
		SET NEW.id = UUID();
    END IF;
END;
