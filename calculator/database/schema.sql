-- BRIX AOV Revenue Growth Calculator: lead storage
-- MySQL 5.7+ / MariaDB 10.3+. All timestamps are stored in UTC.
--
-- Import:  mysql -u root -p < database/schema.sql
-- or run:  php database/setup.php   (uses the DB_* values in .env)

CREATE DATABASE IF NOT EXISTS `brix_aov_calculator`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `brix_aov_calculator`;

CREATE TABLE IF NOT EXISTS `brix_aov_leads` (
  `id`                       INT UNSIGNED      NOT NULL AUTO_INCREMENT,

  -- Demo form
  `full_name`                VARCHAR(120)      NOT NULL,
  `email`                    VARCHAR(190)      NOT NULL,
  `store_url`                VARCHAR(255)      NOT NULL COMMENT 'Website URL, normalised to https://host[/path]',
  `phone`                    VARCHAR(32)       NULL COMMENT 'Required by the form unless PHONE_REQUIRED=false',

  -- Calculator inputs, exactly as the visitor set them
  `currency`                 CHAR(3)           NOT NULL DEFAULT 'USD',
  `total_revenue`            DECIMAL(15,2)     NOT NULL COMMENT 'Step 1, same period as number_of_orders (ideally last 30 days)',
  `number_of_orders`         INT UNSIGNED      NOT NULL,
  `monthly_visitors`         INT UNSIGNED      NOT NULL,
  `conversion_rate`          DECIMAL(5,2)      NOT NULL COMMENT 'Percent, e.g. 2.50',
  `current_aov`              DECIMAL(12,2)     NOT NULL COMMENT 'Step 2 slider value used for the results',
  `aov_increase_percentage`  DECIMAL(5,2)      NOT NULL,

  -- Results shown to the visitor (estimates)
  `estimated_new_aov`        DECIMAL(12,2)     NOT NULL,
  `estimated_monthly_orders` INT UNSIGNED      NOT NULL,
  `estimated_extra_monthly`  DECIMAL(15,2)     NOT NULL,
  `estimated_extra_yearly`   DECIMAL(15,2)     NOT NULL,

  -- Attribution
  `utm_source`               VARCHAR(100)      NULL,
  `utm_medium`               VARCHAR(100)      NULL,
  `utm_campaign`             VARCHAR(100)      NULL,
  `utm_term`                 VARCHAR(100)      NULL,
  `utm_content`              VARCHAR(100)      NULL,
  `referrer`                 VARCHAR(255)      NULL,

  -- Abuse protection (the IP is stored only as an HMAC, never in plain text)
  `ip_hash`                  CHAR(64)          NULL,
  `user_agent`               VARCHAR(255)      NULL,
  `submission_count`         SMALLINT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Repeat bookings from the same email within 24h update this row',

  `created_at`               DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`               DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  KEY `idx_email_created` (`email`, `created_at`),
  KEY `idx_ip_updated` (`ip_hash`, `updated_at`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
