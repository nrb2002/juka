# Issue #3 — Employer Profiles & Job Management

**Priority:** High  
**Milestone:** Day 3  
**Project:** Juka

## Objective

Allow employers to create and manage their organization profiles, publish job opportunities, and manage their job postings.

## 1. Database structure

Create the following MySQL tables:

- `employer_profiles`
- `jobs`
- `job_skills`
- `job_languages`

All tables must use InnoDB and UTF-8 (`utf8mb4`).

Every employer profile must be linked to its owner through `user_id`.

Every job posting must be linked to its employer profile through `employer_profile_id`.

## 2. Employer profile

Employers must be able to create and manage:

- Organization/company name.
- Company logo.
- Organization description.
- Industry or sector.
- Province.
- City.
- Contact email.
- Contact phone.
- Website (optional).

## 3. Job management

Employers must be able to:

- Create job postings.
- Edit existing job postings.
- Save unpublished jobs as drafts.
- Publish job postings.
- Deactivate or close job postings.
- Delete job postings when appropriate.
- View all their job postings.

## 4. Job posting fields

Each job must support:

- Job title.
- Job description.
- Responsibilities.
- Required qualifications.
- Education level.
- Minimum years of experience.
- Required skills.
- Required languages.
- Province and city.
- Employment type.
- Salary range (optional).
- Application deadline.
- Publication status.
- Creation and update dates.

Employment types should include:

- Full-time.
- Part-time.
- Contract.
- Internship.
- Temporary.
- Remote, where applicable.

## 5. Employer dashboard

Create an employer dashboard showing:

- Organization profile completion.
- Total jobs.
- Active jobs.
- Draft jobs.
- Closed jobs.
- Job management actions.

## 6. Public job listings

Create public pages where visitors can:

- Browse active job opportunities.
- Search by job title or keywords.
- Filter by province, city, sector and employment type.
- View complete job descriptions.

## 7. Security and access control

- Only users with the `employer` role can access employer functionality.
- Employers can only modify their own organization profiles.
- Employers can only modify or delete jobs belonging to their organization.
- Validate all form inputs on the server.
- Protect all state-changing requests with CSRF validation.
- Validate uploaded logos by MIME type and file size.

## Acceptance Criteria

- An employer can create and update an organization profile.
- An employer can create, edit, publish and close job postings.
- Job data is correctly stored in MySQL.
- Employers cannot access or modify another employer's data.
- Public visitors can browse active job postings.
- All interfaces are responsive and mobile-friendly.

## Deliverable

A functional employer dashboard, organization profile management system and job publication module.