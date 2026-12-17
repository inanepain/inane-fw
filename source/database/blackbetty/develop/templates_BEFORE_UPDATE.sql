CREATE DEFINER = root@localhost TRIGGER develop.templates_BEFORE_UPDATE
	BEFORE UPDATE
	ON develop.templates
	FOR EACH ROW
BEGIN
	IF NEW.id <> OLD.id THEN
		IF NOT IS_UUID(NEW.id) THEN
			SET NEW.id = OLD.id;
        END IF;
    END IF;
END;
