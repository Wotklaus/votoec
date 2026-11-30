-- Clase 40: bloqueo temporal tras 3 intentos fallidos.

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS failed_attempts INTEGER     NOT NULL DEFAULT 0,
    ADD COLUMN IF NOT EXISTS locked_until    TIMESTAMPTZ NULL;

-- Cambia el tipo de retorno (nueva columna), así que CREATE OR REPLACE no basta.
DROP FUNCTION IF EXISTS find_user_for_login(VARCHAR);

CREATE FUNCTION find_user_for_login(
    p_email VARCHAR
)
    RETURNS TABLE (
                      id           INTEGER,
                      name         VARCHAR,
                      role         VARCHAR,
                      active       BOOLEAN,
                      password     VARCHAR,
                      locked_until TIMESTAMPTZ
                  )
    LANGUAGE sql
    STABLE
AS $$
SELECT u.id, u.name, u.role, u.active, u.password, u.locked_until
FROM users AS u
WHERE u.email = p_email;
$$;

-- Suma un fallo. Al tercero bloquea 15 minutos y reinicia el contador.
CREATE OR REPLACE FUNCTION register_failed_login(
    p_id INTEGER
)
    RETURNS void
    LANGUAGE sql
AS $$
UPDATE users
SET failed_attempts = CASE WHEN failed_attempts + 1 >= 3 THEN 0
                           ELSE failed_attempts + 1 END,
    locked_until    = CASE WHEN failed_attempts + 1 >= 3 THEN now() + INTERVAL '15 minutes'
                           ELSE locked_until END
WHERE id = p_id;
$$;

-- Login correcto: borra contador y bloqueo.
CREATE OR REPLACE FUNCTION reset_failed_logins(
    p_id INTEGER
)
    RETURNS void
    LANGUAGE sql
AS $$
UPDATE users
SET failed_attempts = 0,
    locked_until    = NULL
WHERE id = p_id;
$$;
