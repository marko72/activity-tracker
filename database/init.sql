-- Schema for activity-tracker.
-- Runs automatically only when the MySQL volume is empty
-- (docker compose down -v && docker compose up -d).

SET NAMES utf8mb4;

CREATE TABLE users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    email         VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE events (
    id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED NOT NULL,
    action     ENUM('login', 'logout', 'registration', 'view_page', 'button_click') NOT NULL,
    target     VARCHAR(50) NULL,
    ip         VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_events_created_at (created_at),
    KEY idx_events_user_created (user_id, created_at),
    KEY idx_events_action_target_created (action, target, created_at),
    CONSTRAINT fk_events_user FOREIGN KEY (user_id) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Demo admin account (password: admin123). Hash generated with:
-- php -r "echo password_hash('admin123', PASSWORD_DEFAULT);"
INSERT INTO users (email, password_hash, role) VALUES
    ('admin@example.com', '$2y$10$5E.FP9BIUoWZhexZuSK8He9v7Rc/idGg3t9.FbV9T57crkQU4YqrK', 'admin');
