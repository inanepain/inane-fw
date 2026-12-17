CREATE DEFINER = root@localhost TRIGGER develop.groups_BEFORE_UPDATE
	BEFORE UPDATE
	ON develop.`groups`
	FOR EACH ROW
BEGIN
	set NEW.modified = CURRENT_TIMESTAMP;
END;
