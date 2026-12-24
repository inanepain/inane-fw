BEGIN;
ALTER TABLE users ADD COLUMN role TEXT NOT NULL DEFAULT 'user' CHECK (role IN ('user', 'admin'));
UPDATE users SET role = 'admin'
 WHERE EXISTS (SELECT 1 FROM json_each(users."groups") WHERE value = 'admin');
COMMIT;
