CREATE TABLE hits (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ts DATETIME NOT NULL,
    path VARCHAR(255) NOT NULL,
    query VARCHAR(255) NOT NULL DEFAULT '',
    referrer_host VARCHAR(255) NULL,
    referrer_path VARCHAR(255) NULL,
    ua_raw VARCHAR(512) NOT NULL,
    browser VARCHAR(32) NOT NULL,
    browser_version VARCHAR(32) NOT NULL,
    os VARCHAR(32) NOT NULL,
    device_type VARCHAR(16) NOT NULL,
    accept_language VARCHAR(64) NULL,
    visitor_hash CHAR(64) NOT NULL,
    INDEX (ts), INDEX (visitor_hash)
) ENGINE=InnoDB;

CREATE TABLE events (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ts DATETIME NOT NULL,
    path VARCHAR(255) NOT NULL,
    event_name VARCHAR(64) NOT NULL,
    visitor_hash CHAR(64) NOT NULL,
    detail VARCHAR(1024) NULL,
    INDEX (ts), INDEX (event_name)
) ENGINE=InnoDB;
