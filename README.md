# Juka — Job Matching Platform

**Connecting talent with opportunity in the Democratic Republic of Congo.**

Juka is a web-based recruitment and job-matching platform designed to connect job seekers with employers across the Democratic Republic of Congo (DRC).

The platform enables candidates to create professional profiles and digital CVs, while employers can publish job opportunities and discover qualified candidates through an automated matching system.

---

## Project Overview

| Item | Description |
|---|---|
| Project | Juka |
| Project owner | Congo Empire |
| Target market | Democratic Republic of Congo |
| Launch language | French |
| Application type | Responsive web application |
| Hosting | Bluehost Shared Hosting |
| Backend | PHP 8.3 |
| Database | MySQL |
| Frontend | HTML5, CSS3, Bootstrap 5, Vanilla JavaScript |
| Architecture | PHP + MySQL + JavaScript |
| Version | 1.0.0 |

## Vision

Make employment opportunities more accessible by simplifying recruitment and connecting qualified candidates with employers.

Juka aims to provide a simple, accessible and efficient recruitment experience adapted to the Congolese job market.

## Core Features

### Job Seekers

- Account registration and authentication.
- Professional profile creation and management.
- Education and professional experience records.
- Skills and language management.
- Digital CV generation and PDF download.
- Optional CV upload (PDF or Word).
- Personalized job recommendations.
- Email notifications for relevant opportunities.

### Employers

- Employer account registration and authentication.
- Organization profile management.
- Company logo and information.
- Job posting creation and management.
- Job search and candidate discovery.
- Candidate profile viewing.
- Access to candidate CVs where authorized.
- Candidate contact functionality.

### Job Matching

Juka will use a weighted matching algorithm to calculate compatibility between candidate profiles and job postings.

| Matching criterion | Weight |
|---|---:|
| Skills | 40% |
| Professional experience | 20% |
| Education | 15% |
| Professional field | 15% |
| Languages | 5% |
| Location | 5% |
| **Total** | **100%** |

A minimum compatibility score of **60%** is planned to trigger automatic candidate notifications.

---

## Account Types

Juka supports three account configurations:

1. **Candidate:** Users looking for employment opportunities.
2. **Employer:** Organizations and recruiters publishing job opportunities.
3. **Candidate + Employer:** Users who can both seek employment and recruit candidates.

Role-based access control determines which features and information each account can access.

---

## Technology Stack

### Backend
- PHP 8.3
- PDO
- MySQL

### Frontend
- HTML5
- CSS3
- Bootstrap 5
- Vanilla JavaScript

### Security
- PHP password hashing.
- PDO prepared statements.
- CSRF protection.
- Secure session management.
- Role-based access control.
- Server-side input validation.
- Record ownership verification.

### Infrastructure
- Bluehost Shared Hosting.
- Apache.
- MySQL.
- PHP-compatible cron jobs for background tasks.

**Architecture decision:** The MVP uses PHP, MySQL and Vanilla JavaScript to remain compatible with the existing Bluehost shared hosting environment. Node.js, React and additional server infrastructure are not required.

---

## Development Roadmap

The project is organized into five development Issues.

| Issue | Title | Status |
|---|---|---|
| #1 | Foundation & Authentication | Completed |
| #2 | Candidate Profile & Resume | Planned |
| #3 | Employer Profiles & Job Management | Planned |
| #4 | Job Matching & Email Notifications | Planned |
| #5 | Testing, Security & Deployment | Planned |

### Issue #1 — Foundation & Authentication

Completed functionality:

- Initial application structure.
- MySQL database connection using PDO.
- Database schema for users and roles.
- User registration.
- Login and logout.
- Session management.
- CSRF token generation and validation.
- Candidate and employer roles.
- Role-based access helper functions.
- Protected dashboard.

### Issue #2 — Candidate Profile & Resume

Planned functionality:

- Candidate profile management.
- Education and professional experience.
- Skills and languages.
- Profile completion indicator.
- PDF CV generation.
- Optional document uploads.

### Issue #3 — Employer Profiles & Job Management

Planned functionality:

- Organization profile management.
- Company logo upload.
- Job creation and editing.
- Job publication and closure.
- Public job listings.
- Job search and filtering.

### Issue #4 — Job Matching & Email Notifications

Planned functionality:

- Weighted matching algorithm.
- Compatibility score calculation.
- Candidate job recommendations.
- Automated email notifications.
- Employer access to matching candidates.
- Duplicate notification prevention.

### Issue #5 — Testing, Security & Deployment

Planned functionality:

- Functional testing.
- Security audit.
- Performance optimization.
- Production configuration.
- Backups and logging.
- Final deployment and launch preparation.

---

## Development Milestones

Each Issue follows the same checkpoints:

| Milestone | Description |
|---|---|
| M0 | Specifications approved |
| M1 | Database structure completed |
| M2 | Backend completed |
| M3 | User interface completed |
| M4 | Functional tests passed |
| M5 | Issue validated and closed |

These milestones provide a consistent way to track progress and preserve development history.

---

## Project Structure

The application is organized around the following structure:

```text


juka/
│
├── api/
│   │
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── csrf.php
│   │
│   ├── candidate/
│   │   ├── profile.php
│   │   ├── education.php
│   │   ├── experience.php
│   │   ├── skills.php
│   │   ├── languages.php
│   │   ├── preferences.php
│   │   └── import-resume.php
│   │
│   ├── employer/
│   │   ├── profile.php
│   │   ├── jobs.php
│   │   └── job-status.php
│   │
│   ├── jobs/
│   │   ├── list.php
│   │   ├── details.php
│   │   └── search.php
│   │
│   ├── matching/
│   │   ├── calculate.php
│   │   └── results.php
│   │
│   └── notifications/
│       ├── list.php
│       └── mark-read.php
│
├── assets/
│   │
│   ├── css/
│   │   ├── style.css
│   │   ├── auth.css
│   │   ├── candidate.css
│   │   ├── employer.css
│   │   └── dashboard.css
│   │
│   ├── js/
│   │   ├── app.js
│   │   ├── auth.js
│   │   ├── candidate.js
│   │   ├── education.js
│   │   ├── experience.js
│   │   ├── skills.js
│   │   ├── languages.js
│   │   ├── employer.js
│   │   ├── jobs.js
│   │   └── notifications.js
│   │
│   └── images/
│       ├── logo.png
│       ├── logo.svg
│       └── default-avatar.png
│
├── candidate/
│   ├── profile.php
│   ├── education.php
│   ├── experience.php
│   ├── resume.php
│   └── import-resume.php
│
├── employer/
│   ├── profile.php
│   ├── dashboard.php
│   ├── jobs.php
│   ├── create-job.php
│   └── edit-job.php
│
├── jobs/
│   ├── index.php
│   └── details.php
│
├── notifications/
│   └── index.php
│
├── config/
│   ├── app.php
│   └── database.php
│
├── database/
│   ├── schema.sql
│   └── migrations/
│       ├── 001_initial_setup.sql
│       ├── 002_candidate_profiles.sql
│       ├── 003_employer_profiles.sql
│       ├── 004_jobs.sql
│       └── 005_matching_notifications.sql
│
├── includes/
│   ├── bootstrap.php
│   ├── functions.php
│   ├── auth.php
│   ├── csrf.php
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   ├── candidate-sidebar.php
│   ├── employer-sidebar.php
│   ├── mailer.php
│   └── pdf-generator.php
│
├── storage/
│   ├── temp/
│   │   └── .htaccess
│   └── logs/
│
├── index.php
├── login.php
├── register.php
├── dashboard.php
├── logout.php
├── 404.php
├── .htaccess
├── README.md
└── .gitignore


```

Additional directories and files will be introduced as development progresses.

---

## Installation & Configuration

### Requirements

- PHP 8.3 or later.
- MySQL 8.0 or compatible MariaDB version.
- Apache web server.
- PDO MySQL extension.
- PHP mbstring extension.
- HTTPS support.

### Configuration

1. Clone or upload the project to your PHP hosting environment.
2. Create a MySQL database.
3. Import `database/schema.sql` through phpMyAdmin.
4. Configure database credentials in `config/database.php`.
5. Configure application settings in `config/app.php`.
6. Set the correct application base URL.
7. Ensure HTTPS is enabled.
8. Open the application in your browser.

### Environment Security

Production credentials must never be committed to GitHub.

The production environment must have:

```php
define('APP_ENV', 'production');
define('APP_DEBUG', false);
```

---

## Security Principles

Juka follows these principles:

- Users can only modify records they own.
- Employers cannot modify another employer's job postings.
- Candidates cannot modify another candidate's profile.
- Sensitive information must be protected against unauthorized access.
- Uploaded CVs must not be exposed through unrestricted public URLs.
- All sensitive operations must be validated on the server.
- Database queries must use prepared statements.

---

## Language & Localization

The initial release targets the Democratic Republic of Congo.

- Primary language: French.
- Geographic scope: DRC.
- Location fields: Provinces and cities of the DRC.
- Email notifications: French.
- Interface: French.

---

## Current Development Status

**Version:** 1.0.0  
**Phase:** Foundation completed; feature development pending.

The authentication foundation is operational. Candidate and employer profiles, job management, matching and notifications remain part of the upcoming development phases.

---

## Ownership

Juka is a project supported by **Congo Empire**.

Website: https://congoempire.org

---

*Juka — Connecting talent with opportunity.*