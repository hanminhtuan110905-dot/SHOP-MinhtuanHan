CREATE TABLE IF NOT EXISTS login_attempts (
 throttle_key CHAR(64) PRIMARY KEY,
 attempts INT NOT NULL DEFAULT 0,
 window_start DATETIME NOT NULL,
 INDEX idx_login_window(window_start)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
