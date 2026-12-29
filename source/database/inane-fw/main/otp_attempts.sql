CREATE TABLE otp_attempts (
	user_id         INTEGER PRIMARY KEY REFERENCES users (id) ON DELETE CASCADE,
	failed_attempts INTEGER NOT NULL DEFAULT 0 CHECK (failed_attempts >= 0),
	locked_until    INTEGER);