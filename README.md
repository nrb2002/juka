# Project: Juka
# Purpose: Put in relation job seekers and employers
 # Author: Baron T. 
 # Start date: 12/24/2026
 # Estimate launch date: 01/02/2027

## 1. Objectif

Create an web app that help job seekers to expose their profile so that employers can see them and contact them for employment. On the other hand, employers may post job opportunities. 


## 2. Technical Requirements

### Frontend
- HTML5
- CSS3
- Bootstrap 5
- Vanilla JavaScript
- Fetch API for asynchronous requests
- Bootstrap Icons

### Backend
- PHP 8.3+
- PDO
- PHP Sessions
- JSON REST-style endpoints

### Database
- MySQL
- InnoDB
- utf8mb4

### Hosting
- Bluehost shared hosting
- HTTPS enabled
- Existing MySQL database
- No Node.js requirement
- No additional hosting infrastructure

### Development constraints
- No React.
- No Vue.
- No Laravel.
- No Node.js.
- No unnecessary dependencies.
- Use reusable PHP and JavaScript components.
- Keep frontend and backend responsibilities separate.

## 3. Project Structure

Create the following directory structure:

```text
juka/
│
├── index.php
├── login.php
├── register.php
├── dashboard.php
├── logout.php
├── .htaccess
│
├── config/
│   ├── app.php
│   └── database.php
│
├── api/
│   └── auth/
│       ├── csrf.php
│       ├── register.php
│       ├── login.php
│       ├── logout.php
│       ├── forgot-password.php
│       └── reset-password.php
│
├── includes/
│   ├── bootstrap.php
│   ├── auth.php
│   ├── functions.php
│   └── csrf.php
│
├── database/
│   └── schema.sql
│
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── auth.css
│   │
│   ├── js/
│   │   ├── app.js
│   │   ├── auth.js
│   │   └── api.js
│   │
│   └── images/
│       └── logo.svg
│
└── vendor/
```

The `vendor/` directory is optional initially. If PHPMailer is installed through Composer, it will be located there.

Sensitive configuration and uploaded files should preferably be stored outside the public web root. If Bluehost prevents this arrangement, protect private directories using Apache access rules.

## 4. Database Design

Create the following tables.

### Table: users

Stores account and authentication information.

| Column | Type | Constraints |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key, auto increment |
| first_name | VARCHAR(100) | NOT NULL |
| last_name | VARCHAR(100) | NOT NULL |
| email | VARCHAR(190) | NOT NULL, UNIQUE |
| phone | VARCHAR(30) | NULL |
| password_hash | VARCHAR(255) | NOT NULL |
| status | ENUM | active, suspended |
| email_verified_at | DATETIME | NULL |
| last_login_at | DATETIME | NULL |
| created_at | DATETIME | NOT NULL |
| updated_at | DATETIME | NOT NULL |

### Table: roles

Stores the available application roles.

| Column | Type | Constraints |
|---|---|---|
| id | TINYINT UNSIGNED | Primary key |
| name | VARCHAR(50) | UNIQUE |
| created_at | DATETIME | NOT NULL |

Initial records:
- candidate
- employer

### Table: user_roles

Establishes a many-to-many relationship between users and roles.

| Column | Type | Constraints |
|---|---|---|
| user_id | BIGINT UNSIGNED | Foreign key |
| role_id | TINYINT UNSIGNED | Foreign key |
| created_at | DATETIME | NOT NULL |

Composite primary key: `(user_id, role_id)`.

### Table: password_reset_tokens

Stores password reset tokens.

| Column | Type | Constraints |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| user_id | BIGINT UNSIGNED | Foreign key |
| token_hash | VARCHAR(255) | NOT NULL |
| expires_at | DATETIME | NOT NULL |
| used_at | DATETIME | NULL |
| created_at | DATETIME | NOT NULL |

Add indexes on user_id and expires_at.

### Database requirements

- Use InnoDB for all tables.
- Use utf8mb4_unicode_ci.
- Enforce foreign keys.
- Use unique constraints for email addresses and role names.
- Never store plain-text passwords.
- Use `password_hash()` and `password_verify()`.