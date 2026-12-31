
-- ==========================================
-- ISSUE 3: EMPLOYER PROFILES & JOB OFFERS
-- ==========================================

-- 1. EMPLOYER PROFILES
CREATE TABLE employer_profiles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT UNSIGNED NOT NULL UNIQUE,

    company_name VARCHAR(190) NOT NULL,
    company_logo VARCHAR(255) DEFAULT NULL,
    company_description TEXT DEFAULT NULL,

    industry VARCHAR(150) NOT NULL,

    province VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,

    contact_email VARCHAR(190) NOT NULL,
    contact_phone VARCHAR(30) NOT NULL,

    website VARCHAR(255) DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_employer_profile_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 2. JOBS
CREATE TABLE jobs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    employer_profile_id INT UNSIGNED NOT NULL,

    job_title VARCHAR(190) NOT NULL,
    job_description TEXT NOT NULL,
    responsibilities TEXT DEFAULT NULL,
    qualifications TEXT DEFAULT NULL,

    education_level VARCHAR(100) DEFAULT NULL,
    minimum_experience TINYINT UNSIGNED DEFAULT 0,

    province VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,

    employment_type ENUM(
        'Full-time',
        'Part-time',
        'Contract',
        'Internship',
        'Temporary'
    ) NOT NULL,

    work_mode ENUM(
        'On-site',
        'Hybrid',
        'Remote'
    ) NOT NULL DEFAULT 'On-site',

    salary_min DECIMAL(12,2) DEFAULT NULL,
    salary_max DECIMAL(12,2) DEFAULT NULL,
    salary_currency CHAR(3) DEFAULT 'USD',

    application_deadline DATE DEFAULT NULL,

    status ENUM(
        'draft',
        'published',
        'closed'
    ) NOT NULL DEFAULT 'draft',

    published_at TIMESTAMP NULL DEFAULT NULL,
    closed_at TIMESTAMP NULL DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_jobs_employer (employer_profile_id),
    INDEX idx_jobs_status (status),
    INDEX idx_jobs_province (province),
    INDEX idx_jobs_city (city),
    INDEX idx_jobs_employment_type (employment_type),
    INDEX idx_jobs_deadline (application_deadline),

    CONSTRAINT fk_job_employer_profile
        FOREIGN KEY (employer_profile_id)
        REFERENCES employer_profiles(id)
        ON DELETE CASCADE

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 3. JOB SKILLS
CREATE TABLE job_skills (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    job_id INT UNSIGNED NOT NULL,

    skill_name VARCHAR(150) NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_job_skill (job_id, skill_name),

    CONSTRAINT fk_job_skill_job
        FOREIGN KEY (job_id)
        REFERENCES jobs(id)
        ON DELETE CASCADE

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 4. JOB LANGUAGES
CREATE TABLE job_languages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    job_id INT UNSIGNED NOT NULL,

    language_name VARCHAR(100) NOT NULL,
    proficiency VARCHAR(50) DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_job_language (job_id, language_name),

    CONSTRAINT fk_job_language_job
        FOREIGN KEY (job_id)
        REFERENCES jobs(id)
        ON DELETE CASCADE

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
