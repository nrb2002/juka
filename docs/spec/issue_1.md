# Issue #1 – Project Foundation & Authentication

**Projet :** Juka  
**Durée :** Jour 1  
**Priorité :** High  
**Statut initial :** To Do

## 1. Objectif

Establish the technical foundation of Juka and implement a secure authentication system that allows users to register, log in, log out, and access their personal dashboard.

The application must support multiple roles per user:
- Job Seeker (Chercheur d'emploi)
- Employer (Employeur)

A user can have either one role or both roles simultaneously.

The application must be responsive, mobile-first, and compatible with the existing Bluehost shared hosting environment.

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

## 5. Authentication Features

### A. Registration

Create a responsive registration page.

Required fields:
- First name
- Last name
- Email address
- Phone number (optional)
- Password
- Confirm password
- Account role selection

Role selection must allow:
- Job Seeker
- Employer
- Both

Requirements:
- Validate all fields on the server.
- Validate email format.
- Check email uniqueness.
- Require a password of at least 10 characters.
- Verify password confirmation.
- Hash passwords using PHP's PASSWORD_DEFAULT.
- Insert the user into the users table.
- Assign the selected roles in user_roles.
- Create a secure authenticated session after successful registration.
- Redirect the user to the appropriate dashboard.

### B. Login

Required fields:
- Email address
- Password

Requirements:
- Verify credentials using password_verify().
- Reject suspended accounts.
- Regenerate the session ID after successful authentication.
- Store user ID and authorized roles in the session.
- Update last_login_at.
- Return a consistent JSON response.

### C. Logout

Requirements:
- Destroy the authenticated session.
- Clear session data.
- Expire the session cookie.
- Redirect the user to the login page.

### D. Password Recovery

Implement:
- Forgot password form.
- Secure, single-use reset token.
- Token expiration.
- Password update.
- Token invalidation after successful reset.

Return a generic success message whether or not the email exists, to avoid account enumeration.

### E. Session Authentication

Implement centralized authentication helpers.

Required functions:
- `isAuthenticated()`
- `requireAuth()`
- `currentUser()`
- `currentUserRoles()`
- `hasRole($role)`
- `requireRole($role)`

All protected pages and APIs must verify authentication server-side.

## 6. API Endpoints

All authentication endpoints must return JSON.

### GET /api/auth/csrf.php

Purpose:
- Generate or retrieve a CSRF token.

Expected response:

```json
{
  "success": true,
  "csrf_token": "generated-token"
}
```

### POST /api/auth/register.php

Purpose:
- Register a new user.

Expected request:

```json
{
  "first_name": "Jean",
  "last_name": "Dupont",
  "email": "jean@example.com",
  "phone": "",
  "password": "SecurePassword123",
  "password_confirmation": "SecurePassword123",
  "roles": ["candidate", "employer"],
  "csrf_token": "generated-token"
}
```

Expected success response:

```json
{
  "success": true,
  "message": "Votre compte a été créé avec succès.",
  "redirect": "/dashboard.php"
}
```

### POST /api/auth/login.php

Purpose:
- Authenticate an existing user.

Expected success response:

```json
{
  "success": true,
  "message": "Connexion réussie.",
  "redirect": "/dashboard.php"
}
```

### POST /api/auth/logout.php

Purpose:
- End the authenticated session.

### POST /api/auth/forgot-password.php

Purpose:
- Request a password reset email.

### POST /api/auth/reset-password.php

Purpose:
- Validate reset token and update password.

### API response conventions

Success:

```json
{
  "success": true,
  "message": "Operation completed successfully."
}
```

Error:

```json
{
  "success": false,
  "message": "Une erreur est survenue.",
  "errors": {}
}
```

Use appropriate HTTP status codes:
- 200: Successful request.
- 201: Account created.
- 400: Invalid request.
- 401: Authentication required or invalid credentials.
- 403: Unauthorized or CSRF validation failure.
- 409: Duplicate email.
- 422: Validation error.
- 429: Too many requests.
- 500: Server error.

Never expose SQL errors, database credentials, stack traces, or sensitive information in API responses.

## 7. Frontend Requirements

### Registration Page

Design:
- Clean and professional layout.
- Juka logo and branding.
- Mobile-first responsive design.
- Clearly labeled input fields.
- Password visibility toggle.
- Password confirmation.
- Role selection using selectable cards or checkboxes.
- Client-side validation.
- Loading state during submission.
- Success and error feedback.

### Login Page

Include:
- Email input.
- Password input.
- Show/hide password.
- Remember me only if a secure persistent-login implementation is included; otherwise omit it.
- Forgot password link.
- Registration link.

### Dashboard

Create the initial dashboard shell.

Display:
- Welcome message.
- User's full name.
- Account role(s).
- Profile completion placeholder.
- Navigation based on authorized roles.
- Logout action.

For users with both roles, provide a clear way to switch between candidate and employer spaces.

Day 1 does not require the complete candidate or employer dashboards. Those belong to subsequent issues.

## 8. UI/UX Requirements

- Mobile-first responsive layout.
- Bootstrap 5 grid system.
- Consistent typography and spacing.
- Professional, minimal interface.
- Accessible form labels.
- Clear error messages.
- Loading indicators for asynchronous actions.
- No full-page reload for normal authentication submissions.
- Consistent navigation.
- French interface text.

Suggested visual identity:
- Primary: Deep blue.
- Background: White / light gray.
- Accent: Teal or turquoise.
- Cards: Subtle borders and rounded corners.

## 9. Security Requirements

Implement the following from the beginning:

1. Password hashing with password_hash().
2. Password verification with password_verify().
3. PDO prepared statements.
4. CSRF protection on all state-changing requests.
5. Session ID regeneration after login.
6. Secure, HttpOnly and SameSite=Lax session cookies.
7. HTTPS in production.
8. Server-side validation.
9. Authentication and role authorization checks.
10. Login rate limiting.
11. Generic authentication error messages.
12. Secure password reset tokens generated using random_bytes().
13. No sensitive files accessible through public URLs.
14. No credentials committed to GitHub.

Configure sessions with:
- session.use_strict_mode = 1
- session.use_only_cookies = 1
- session.cookie_httponly = 1
- session.cookie_secure = 1 in HTTPS production
- session.cookie_samesite = Lax

Use a configurable cookie path appropriate to the installation directory.

## 10. Environment Configuration

Create config/app.php for:
- Application name.
- Base URL.
- Environment (development/production).
- Timezone: Africa/Kinshasa.
- Debug mode.
- Session configuration.

Create config/database.php for:
- Database host.
- Database name.
- Database username.
- Database password.
- PDO connection.
- Exception mode.
- UTF-8 character encoding.

Credentials must come from environment configuration or a private configuration file outside version control.

Create a `.gitignore` containing:
- Private environment files.
- Database backups.
- Temporary files.
- Private uploads.
- Logs.
- Local development configuration.

Do not commit database passwords or SMTP credentials.

## 11. Acceptance Criteria

The issue is considered complete only when all the following tests pass.

### Registration
- [ ] A visitor can create a new account.
- [ ] Required fields are validated.
- [ ] Invalid emails are rejected.
- [ ] Duplicate emails are rejected.
- [ ] Weak passwords are rejected.
- [ ] Passwords are hashed in MySQL.
- [ ] A user can select candidate only.
- [ ] A user can select employer only.
- [ ] A user can select both roles.
- [ ] Successful registration creates an authenticated session.

### Login and Logout
- [ ] Existing users can log in.
- [ ] Invalid credentials are rejected.
- [ ] Suspended accounts cannot log in.
- [ ] Session ID changes after authentication.
- [ ] Logout destroys the session.
- [ ] Protected pages redirect unauthenticated users.

### Role Management
- [ ] Candidate-only users cannot access employer-only resources.
- [ ] Employer-only users cannot access candidate-only resources.
- [ ] Users with both roles can access both spaces.
- [ ] Role authorization is enforced by PHP, not only JavaScript.

### Interface
- [ ] Registration works on mobile.
- [ ] Login works on mobile.
- [ ] Dashboard works on mobile and laptop.
- [ ] Form validation feedback is visible.
- [ ] Loading and success states work correctly.

### Database and Security
- [ ] All tables are created successfully.
- [ ] Foreign keys work.
- [ ] CSRF validation works.
- [ ] PDO connection works on Bluehost.
- [ ] Sensitive configuration is not publicly accessible.
- [ ] No PHP warnings or fatal errors occur during normal operation.

### Password Recovery
- [ ] Password reset tokens are securely generated.
- [ ] Expired tokens are rejected.
- [ ] Used tokens cannot be reused.
- [ ] Passwords are updated securely.

## 12. Out of Scope

The following features belong to subsequent issues:

- Candidate profile creation.
- CV upload and PDF generation.
- Employer company profiles.
- Job posting management.
- Job matching algorithm.
- Email notifications for matching jobs.
- Candidate search.
- Applications management.
- Advanced analytics.
- Admin dashboard.

## 13. Final Deliverable

At the end of Day 1, Juka must have:

- A working PHP/MySQL application.
- A complete authentication system.
- Multi-role account support.
- Secure PHP sessions.
- Responsive registration and login interfaces.
- An initial authenticated dashboard.
- A modular project structure ready for Issue #2.

**Definition of Done:** The application is deployed on Bluehost, and a new user can register, authenticate, access the dashboard, and log out successfully without errors.