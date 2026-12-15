BEGIN IMMEDIATE;

ALTER TABLE user ADD COLUMN email_verified_at TEXT;
ALTER TABLE user ADD COLUMN pending_email TEXT;
ALTER TABLE user ADD COLUMN email_token_hash TEXT;
ALTER TABLE user ADD COLUMN email_token_expires_at INTEGER;
ALTER TABLE user ADD COLUMN email_token_sent_at INTEGER;
CREATE UNIQUE INDEX user_email_token_hash_idx ON user(email_token_hash);

CREATE TABLE IF NOT EXISTS password_resets (
    id INTEGER PRIMARY KEY,
    email TEXT NOT NULL,
    token_hash TEXT NOT NULL,
    expires_at TEXT NOT NULL
);

-- Les anciens liens de réinitialisation étaient affichés dans le navigateur.
DELETE FROM password_resets;

CREATE TRIGGER user_email_clear_password_resets AFTER UPDATE OF email ON user
WHEN OLD.email <> NEW.email
BEGIN
    DELETE FROM password_resets WHERE email IN (OLD.email, NEW.email);
END;

COMMIT;
