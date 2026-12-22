-- Demo requests from the website form. api/lead.php creates this table by itself the first time it is
-- needed; you can also import this file in phpMyAdmin.
CREATE TABLE IF NOT EXISTS website_leads (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  submission_id VARCHAR(64)  NOT NULL,
  name          VARCHAR(120) NOT NULL,
  email         VARCHAR(190) NOT NULL,
  store         VARCHAR(255) NULL,
  features      VARCHAR(500) NULL,
  demo_day      DATE         NOT NULL,
  demo_time     VARCHAR(16)  NOT NULL,
  timezone      VARCHAR(64)  NULL,
  plan_pick     VARCHAR(32)  NULL,
  visitor_hash  CHAR(64)     NOT NULL,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uniq_submission (submission_id),
  KEY idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
