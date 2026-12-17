CREATE TABLE world_x.countryinfo (
	doc          JSON NULL,
	_id          VARBINARY(32) AS (JSON_UNQUOTE(JSON_EXTRACT(`doc`, _utf8mb4'$._id'))) STORED
		PRIMARY KEY,
	_json_schema JSON AS (_utf8mb4'{"type":"object"}'));
