CREATE TABLE wf.node_connection (
	node_connection_id INT UNSIGNED AUTO_INCREMENT
		PRIMARY KEY,
	incoming_node_id   INT UNSIGNED NOT NULL,
	outgoing_node_id   INT UNSIGNED NOT NULL);
