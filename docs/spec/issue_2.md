# ISSUE #2 — Candidate Profile & Resume

**Priority:** High  
**Objective:** Allow job seekers to create, manage and share a complete professional profile that serves as their digital CV.

### Tasks

1. Database
   - Create `candidate_profiles`.
   - Create `candidate_education`.
   - Create `candidate_experience`.
   - Create `candidate_skills`.
   - Create `candidate_languages`.
   - Create `candidate_documents`.

2. Candidate profile
   - Personal information.
   - Professional title.
   - Profile photo.
   - Province and city.
   - Professional summary.
   - Desired job position.
   - Employment status.
   - Years of experience.
   - Availability.

3. Education and experience
   - Add, edit and delete education records.
   - Add, edit and delete professional experience.
   - Add and remove skills.
   - Add languages and proficiency levels.

4. CV management
   - Generate a downloadable PDF CV from the candidate profile.
   - Upload an existing PDF or Word CV.
   - Allow candidates to replace or delete uploaded documents.
   - Automatic document extraction is deferred unless feasible within the MVP.

5. Interface
   - Candidate profile completion indicator.
   - Profile editing forms.
   - CV preview and download.
   - Responsive mobile-first design.

### Acceptance Criteria

- A candidate can create and update their profile.
- Profile information is stored in MySQL.
- A candidate can manage education, experience, skills and languages.
- A downloadable PDF CV is generated.
- Uploaded documents are securely stored and validated.
- A candidate can only access and modify their own profile.
- Employers cannot modify candidate profiles.

### Deliverable

A functional candidate profile and downloadable digital CV.

---

## ISSUE #3 — Employer Profiles & Job Management

**Priority:** High  
**Objective:** Allow employers to create company profiles and publish structured job opportunities.

### Tasks

1. Database
   - Create `employer_profiles`.
   - Create `jobs`.
   - Create `job_skills`.
   - Create `job_languages`.

2. Employer profile
   - Company or organization name.
   - Logo.
   - Organization description.
   - Industry or sector.
   - Province and city.
   - Contact information.
   - Website (optional).

3. Job management
   - Create job postings.
   - Edit and delete job postings.
   - Activate, deactivate and close job postings.
   - View published and unpublished jobs.

4. Job posting fields
   - Job title.
   - Job description.
   - Responsibilities.
   - Required qualifications.
   - Education level.
   - Required experience.
   - Required skills.
   - Required languages.
   - Location.
   - Employment type.
   - Salary range (optional).
   - Application deadline.

5. Interface
   - Employer dashboard.
   - Company profile management.
   - Job creation and editing forms.
   - Job listing management.
   - Public job detail pages.

### Acceptance Criteria

- An employer can create and update a company profile.
- An employer can publish, edit and close job postings.
- Job information is stored in MySQL.
- Only the employer who owns a job can modify or delete it.
- Public visitors can view active job postings.
- Job forms work on mobile and desktop.

### Deliverable

A functional employer space with company profiles and job management.

---

## ISSUE #4 — Job Matching & Email Notifications

**Priority:** High  
**Objective:** Automatically identify relevant job opportunities for candidates and notify them by email.

### Tasks

1. Matching engine

Implement an initial weighted matching algorithm:

| Matching criterion | Weight |
|---|---:|
| Skills | 40% |
| Professional experience | 20% |
| Education | 15% |
| Professional field | 15% |
| Languages | 5% |
| Location | 5% |
| **Total** | **100%** |

2. Matching logic
   - Compare candidate profiles with active job postings.
   - Calculate a compatibility score.
   - Identify matches at or above 60%.
   - Prevent duplicate match notifications.
   - Recalculate matches when relevant profiles or job postings change.

3. Notifications
   - Send email notifications to candidates when relevant jobs are identified.
   - Include the job title, employer and location.
   - Include a link to the job posting.
   - Record notification status and delivery attempts.

4. Candidate experience
   - Display matched opportunities in the candidate dashboard.
   - Display compatibility percentage.
   - Allow candidates to view the complete job description.

5. Employer experience
   - Display matching candidates for each job.
   - View candidate profiles and downloadable CVs.
   - Provide an authorized way to contact candidates by email.

6. Background processing
   - Use Bluehost-compatible PHP scripts and cron jobs where appropriate.
   - Avoid requiring Node.js or a permanently running server process.

### Acceptance Criteria

- The matching engine calculates scores using the defined weights.
- Matches below 60% do not trigger automatic notifications.
- Candidates receive email notifications for qualifying matches.
- Duplicate notifications are prevented.
- Employers can view relevant candidates.
- Candidate contact information and CVs respect access permissions.
- Matching operations are logged.

### Deliverable

A working job-matching engine with automated email notifications.

---

## ISSUE #5 — Testing, Security & Deployment

**Priority:** Critical  
**Objective:** Prepare Juka for a reliable and secure public launch in the DRC.

### Tasks

1. Functional testing
   - Registration and login.
   - Logout and session management.
   - Candidate profile creation and editing.
   - Employer profile creation and editing.
   - Job publication and management.
   - Matching calculations.
   - Email notifications.
   - PDF generation and document uploads.

2. Security
   - Validate and sanitize user inputs.
   - Protect against SQL injection.
   - Prevent XSS and CSRF attacks.
   - Enforce role-based access control.
   - Enforce ownership checks for private records.
   - Validate uploaded files by MIME type and size.
   - Prevent unauthorized access to uploaded CVs.
   - Secure session cookies.
   - Protect sensitive configuration files.
   - Disable public error display.

3. Performance and reliability
   - Optimize database queries.
   - Add appropriate database indexes.
   - Test mobile responsiveness.
   - Test common desktop browsers.
   - Verify email delivery.
   - Implement error logging.
   - Configure database and file backups.

4. Deployment
   - Configure production environment.
   - Set `APP_DEBUG` to false.
   - Verify HTTPS.
   - Review file and directory permissions.
   - Configure cron jobs if needed.
   - Perform final production testing.

5. Launch preparation
   - Create a basic public homepage.
   - Add privacy policy and terms of use.
   - Add contact information.
   - Prepare basic user instructions.

### Acceptance Criteria

- All core workflows pass testing.
- Unauthorized users cannot access private data.
- No critical security vulnerabilities remain.
- Email notifications work reliably.
- The application works on mobile and desktop.
- Production configuration is enabled.
- Backups and error logging are operational.
- Juka is ready for public use.

### Deliverable

A tested, secured and production-ready Juka application.