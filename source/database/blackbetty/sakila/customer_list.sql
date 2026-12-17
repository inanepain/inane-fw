CREATE DEFINER = root@localhost VIEW sakila.customer_list AS
SELECT
	`cu`.`customer_id`                               AS `ID`,
	CONCAT(`cu`.`first_name`, ' ', `cu`.`last_name`) AS `name`,
	`a`.`address`                                    AS `address`,
	`a`.`postal_code`                                AS `zip code`,
	`a`.`phone`                                      AS `phone`,
	`sakila`.`city`.`city`                           AS `city`,
	`sakila`.`country`.`country`                     AS `country`,
	IF(`cu`.`active`, 'active', '')                  AS `notes`,
	`cu`.`store_id`                                  AS `SID`
FROM
	(((`sakila`.`customer` `cu` JOIN `sakila`.`address` `a` ON ((`cu`.`address_id` = `a`.`address_id`))) JOIN `sakila`.`city`
	  ON ((`a`.`city_id` = `sakila`.`city`.`city_id`))) JOIN `sakila`.`country` ON ((`sakila`.`city`.`country_id` = `sakila`.`country`.`country_id`)));
