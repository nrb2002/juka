# ISSUE #1 — Foundation & Authentication

**Project:** Juka  
**Priority:** High  
**Milestone:** Day 1  
**Status:** COMPLETED  
**Version:** 1.0.0

---

## Objective

Establish the technical foundation of Juka, including the project structure, MySQL database, PHP backend, user authentication, session management and initial dashboard.

The application must support candidate and employer accounts, including users who have both roles.

The platform must be responsive, secure and compatible with Bluehost shared hosting.

---

## 1. Hosting & Project Setup

### Tasks

- Configure the application on Bluehost.
- Create the project directory.
- Configure PHP 8.3.
- Establish the MySQL database connection.
- Configure the application URL.
- Configure the application timezone.
- Establish the initial directory structure.

### Configuration

| Setting | Value |
|---|---|
| Hosting | Bluehost Shared Hosting |
| PHP | 8.3 |
| Database | MySQL |
| Application URL | `/juka` |
| Timezone | Africa/Kinshasa |
| Session name | JUKA_SESSION |

### Result

Application successfully deployed in the Juka directory on Bluehost.

---

## 2. Project Structure

### Initial directories

```text
juka/
│
├── api/
│   └── auth/
│       ├── register.php
│       ├── login.php
│       ├── logout.php
│       └── csrf.php
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── config/
│   ├── app.php
│   └── database.php
│
├── database/
│   └── schema.sql
│
├── includes/
│   ├── bootstrap.php
│   ├── functions.php
│   ├── auth.php
│   └── csrf.php
│
├── index.php
├── login.php
├── dashboard.php
└── README.md
```

Additional files can be introduced as the application grows.

---

## 3. Database Setup

### Tasks

- Create the MySQL database.
- Configure PDO.
- Use UTF-8 (`utf8mb4`).
- Create the initial database tables.
- Establish foreign key relationships.

### Tables created

**users**

Stores:
- User ID.
- First name.
- Last name.
- Email.
- Phone number.
- Password hash.
- Account status.
- Email verification date.
- Last login date.
- Creation and update dates.

**roles**

Stores available account roles:
- candidate
- employer

**user_roles**

Associates users with one or more roles.

**password_reset_tokens**

Stores password reset tokens and expiration information.

### Result

Database schema successfully imported and PDO connection tested.

---

## 4. Authentication System

### Registration

Implemented:
- User registration.
- First and last name.
- Email validation.
- Password hashing.
- Duplicate email prevention.
- Role assignment.
- Database transactions.
- Session creation after successful registration.

### Login

Implemented:
- Email and password authentication.
- Password verification.
- Account status validation.
- Session ID regeneration.
- Role retrieval.
- Last login update.
- JSON responses for frontend handling.

### Logout

Implemented:
- Logout confirmation modal.
- CSRF validation.
- Session data destruction.
- Session cookie removal.
- Redirection to login page.

### Result

Registration, login and logout successfully tested.

---

## 5. Session & Security Management

### Session configuration

Implemented:
- Secure session configuration.
- Strict session mode.
- Cookie-only sessions.
- HTTP-only cookies.
- Secure cookies over HTTPS.
- SameSite=Lax.
- Session path restricted to `/juka/`.

### CSRF protection

Implemented:
- Secure token generation.
- Session-based token storage.
- Token validation using `hash_equals()`.
- CSRF verification on authentication endpoints.

### Password security

- Passwords stored using PHP password hashing.
- Password verification using `password_verify()`.

### Database security

- PDO connection.
- Native prepared statements.
- Exception-based error handling.
- Database errors written to server logs.

---

## 6. Role Management & Access Control

### Supported roles

- Candidate.
- Employer.

The database supports multiple roles for one user.

### Implemented helper functions

- `isLoggedIn()`
- `currentUserId()`
- `requireAuth()`
- `hasRole()`
- `requireRole()`

### Access control

The application can restrict pages and API endpoints according to user roles.

Examples:

```php
requireRole('candidate');
```

```php
requireRole('employer');
```

```php
requireRole('candidate', 'employer');
```

### Result

Role detection successfully tested using an account with both candidate and employer roles.

Test output:

```text
Utilisateur ID : 3

Candidat : OUI
Employeur : OUI
```

The temporary `test-roles.php` diagnostic file must be removed after testing.

---

## 7. Initial Dashboard

### Features implemented

- Protected dashboard.
- Personalized greeting.
- User first name displayed.
- Account role labels.
- Candidate dashboard section.
- Employer dashboard section.
- Support for users with both roles.
- Logout confirmation modal.
- Responsive Bootstrap layout.
- Juka branding.

### Access protection

Unauthenticated visitors are redirected to the login page.

### Result

Dashboard successfully tested.

---

## 8. Frontend & Branding

### Technologies

- HTML5.
- CSS3.
- Bootstrap 5.3.3.
- Vanilla JavaScript.

### Implemented

- Login interface.
- Responsive dashboard.
- Logout modal.
- Login JavaScript.
- Logout JavaScript.
- Juka logo integration.

The application uses a sky-blue and gold visual identity.

---

## 9. Acceptance Criteria

| Requirement | Result |
|---|---|
| Application deployed on Bluehost | Passed |
| MySQL connection using PDO | Passed |
| Database schema created | Passed |
| User registration | Passed |
| User login | Passed |
| User logout | Passed |
| Session management | Passed |
| CSRF protection | Passed |
| Candidate role | Passed |
| Employer role | Passed |
| Multiple roles per user | Passed |
| Protected dashboard | Passed |
| Role helper functions | Passed |
| Unauthorized dashboard access blocked | Passed |
| Responsive initial interface | Implemented |

---

## 10. Testing Record

The following scenarios were tested:

1. Successful database connection.
2. Successful user registration.
3. Successful user login.
4. Successful logout.
5. Redirect to login after logout.
6. Direct dashboard access blocked when unauthenticated.
7. Correct detection of candidate role.
8. Correct detection of employer role.
9. Correct detection of both roles on the same account.
10. Logout cancellation leaves the session active.

All reported tests passed.

---

## 11. Final Deliverable

A functional Juka application foundation with:

- Bluehost deployment.
- PHP/MySQL architecture.
- User authentication.
- Secure session handling.
- CSRF protection.
- Candidate and employer role management.
- Protected dashboard.
- Responsive frontend foundation.

---

## 12. Known Limitations & Next Steps

The following features are intentionally deferred to subsequent Issues:

- Candidate profile management.
- Education and professional experience.
- Skills and languages.
- PDF CV generation.
- Employer organization profiles.
- Job publication and management.
- Automated job matching.
- Email notifications.
- Full security audit and production hardening.

---

## Final Status

**ISSUE #1: COMPLETED**

The foundation and authentication system are operational and provide the base for the remaining Juka development phases.

**Next:** Issue #2 — Candidate Profile & Resume.