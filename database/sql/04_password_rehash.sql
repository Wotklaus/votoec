-- Clase 41: guarda un hash nuevo tras un login correcto (password_needs_rehash).
CREATE OR REPLACE FUNCTION update_user_password_hash(
    p_id   INTEGER,
    p_hash VARCHAR
)
    RETURNS void
    LANGUAGE sql
AS $$
UPDATE users
SET password   = p_hash,
    updated_at = now()
WHERE id = p_id;
$$;
