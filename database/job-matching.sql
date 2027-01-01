
-- =========================================================
-- JUKA - ISSUE 4
-- Job Matching & Email Notifications
-- Database: szxxwcmy_juka_db
-- =========================================================

-- 1. CANDIDATE PRIVACY SETTINGS
-- Default: information visible only to employers
-- with a qualifying job match.

ALTER TABLE candidate_profiles
    ADD COLUMN email_visibility ENUM(
        'matched_employers',
        'all_employers',
        'hidden'
    ) NOT NULL DEFAULT 'matched_employers',

    ADD COLUMN phone_visibility ENUM(
        'matched_employers',
        'all_employers',
        'hidden'
    ) NOT NULL DEFAULT 'matched_employers',

    ADD COLUMN cv_visibility ENUM(
        'matched_employers',
        'all_employers',
        'hidden'
    ) NOT NULL DEFAULT 'matched_employers';


-- 2. JOB MATCHES
-- One record per candidate and job.
-- Scores are stored from 0 to 100.

CREATE TABLE job_matches (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    candidate_user_id BIGINT UNSIGNED NOT NULL,
    job_id INT UNSIGNED NOT NULL,

    match_score DECIMAL(5,2) NOT NULL DEFAULT 0.00,

    skills_score DECIMAL(5,2) NULL,
    experience_score DECIMAL(5,2) NULL,
    education_score DECIMAL(5,2) NULL,
    field_score DECIMAL(5,2) NULL,
    languages_score DECIMAL(5,2) NULL,
    location_score DECIMAL(5,2) NULL,

    match_status ENUM(
        'qualified',
        'not_qualified'
    ) NOT NULL DEFAULT 'not_qualified',

    algorithm_version VARCHAR(20) NOT NULL DEFAULT '1.0',

    calculated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT uq_job_match_candidate_job
        UNIQUE (candidate_user_id, job_id),

    CONSTRAINT fk_job_match_candidate
        FOREIGN KEY (candidate_user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_job_match_job
        FOREIGN KEY (job_id)
        REFERENCES jobs(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_job_matches_candidate_score (
        candidate_user_id,
        match_score
    ),

    INDEX idx_job_matches_job_score (
        job_id,
        match_score
    ),

    INDEX idx_job_matches_status (
        match_status,
        calculated_at
    )

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- 3. EMAIL NOTIFICATIONS
-- One notification per candidate, job and notification type.
-- Failed notifications are retried using the same record.

CREATE TABLE email_notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT UNSIGNED NOT NULL,
    job_id INT UNSIGNED NOT NULL,

    notification_type VARCHAR(50) NOT NULL DEFAULT 'job_match',

    status ENUM(
        'pending',
        'processing',
        'sent',
        'failed'
    ) NOT NULL DEFAULT 'pending',

    attempts SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    max_attempts SMALLINT UNSIGNED NOT NULL DEFAULT 5,

    next_attempt_at DATETIME NULL,
    last_attempt_at DATETIME NULL,
    sent_at DATETIME NULL,

    last_error TEXT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT uq_email_notification_user_job_type
        UNIQUE (user_id, job_id, notification_type),

    CONSTRAINT fk_email_notification_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_email_notification_job
        FOREIGN KEY (job_id)
        REFERENCES jobs(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_email_notifications_processing (
        status,
        next_attempt_at
    ),

    INDEX idx_email_notifications_user (
        user_id,
        created_at
    )

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- 4. MATCHING QUEUE
-- Records candidate/job changes requiring recalculation.
-- entity_id is polymorphic, so no foreign key is used here.

CREATE TABLE matching_queue (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    entity_type ENUM(
        'candidate',
        'job'
    ) NOT NULL,

    entity_id BIGINT UNSIGNED NOT NULL,

    status ENUM(
        'pending',
        'processing',
        'failed'
    ) NOT NULL DEFAULT 'pending',

    attempts SMALLINT UNSIGNED NOT NULL DEFAULT 0,

    available_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    last_error TEXT NULL,

    processed_at DATETIME NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT uq_matching_queue_entity
        UNIQUE (entity_type, entity_id),

    INDEX idx_matching_queue_processing (
        status,
        available_at
    )

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =========================================================
-- END OF ISSUE 4 DATABASE SETUP
-- =========================================================
