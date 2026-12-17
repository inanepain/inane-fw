CREATE DEFINER = root@localhost TRIGGER sakila.ins_film
	AFTER INSERT
	ON sakila.film
	FOR EACH ROW
BEGIN
    INSERT INTO film_text (film_id, title, description)
        VALUES (new.film_id, new.title, new.description);
  END;
