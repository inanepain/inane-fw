CREATE TABLE annotations.password_reminders (
	email      VARCHAR(191)                            NOT NULL,
	token      VARCHAR(191)                            NOT NULL,
	created_at TIMESTAMP DEFAULT '0000-00-00 00:00:00' NOT NULL)
	COLLATE = utf8mb4_unicode_ci;

CREATE INDEX password_reminders_email_index
	ON annotations.password_reminders (email);

CREATE INDEX password_reminders_token_index
	ON annotations.password_reminders (token);
