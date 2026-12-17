CREATE DEFINER = root@localhost TRIGGER sakila.del_film
	AFTER DELETE
	ON sakila.film
	FOR EACH ROW
BEGIN
    DELETE FROM film_text WHERE film_id = old.film_id;
  END;
