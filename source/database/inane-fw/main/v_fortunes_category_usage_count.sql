CREATE VIEW v_fortunes_category_usage_count AS
SELECT
	categories."value",
	COUNT(fortunes.id) AS usageCount
FROM
	fortunes,
	json_each(details, '$.category') AS categories
WHERE
	json_valid(details)
GROUP BY
	categories."value"
ORDER BY
	usageCount DESC;
