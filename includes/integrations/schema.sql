-- Run once in phpMyAdmin (or the mysql client), inside the site's database.
CREATE TABLE IF NOT EXISTS contact_messages (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  received_at  DATETIME     NOT NULL,
  name         VARCHAR(120) NOT NULL,
  organisation VARCHAR(160) NOT NULL DEFAULT '',
  enquiry_type VARCHAR(60)  NOT NULL DEFAULT '',
  email        VARCHAR(200) NOT NULL,
  message      TEXT         NOT NULL,
  page         VARCHAR(120) NOT NULL DEFAULT '',
  user_agent   VARCHAR(300) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
