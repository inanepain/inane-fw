CREATE VIEW v_fortune_categories AS
SELECT
	id,
	fortune,
	(details ->> '$.category')
FROM
	fortunes;
