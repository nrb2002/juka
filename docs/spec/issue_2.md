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
   - Create `candidate_preferences`.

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
   - Allow candidates to upload an existing PDF or Word CV for temporary processing.
   - Extract available information from uploaded documents when technically feasible.
   - Prefill the candidate profile with extracted information.
   - Allow candidates to review and correct extracted information before saving.
   - Automatically delete uploaded original CV files after processing.
   - Never permanently store original uploaded CV files.
   - Generate PDF CVs on demand without permanently storing generated files.

5. Interface
   - Candidate profile completion indicator.
   - Profile editing forms.
   - Temporary CV import interface.
   - CV preview and download.
   - Responsive mobile-first design.

### Acceptance Criteria

- A candidate can create and update their profile.
- Profile information is stored in MySQL.
- A candidate can manage education, experience, skills and languages.
- A downloadable PDF CV is generated from the saved candidate profile.
- Candidates can temporarily upload supported CV documents.
- Extracted information can prefill the candidate profile when extraction is available.
- Original uploaded CV files are automatically deleted after processing.
- Original uploaded CV files are never permanently stored.
- Generated PDF files are not permanently stored.
- A candidate can only access and modify their own profile.
- Employers cannot modify candidate profiles.
- Authorized employers can view candidate profiles and access generated CVs.

### Deliverable

A functional candidate profile management system with temporary CV import, automatic information extraction where feasible, and downloadable PDF CV generation.

**Important implementation note:** CV extraction is optional for the MVP if hosting limitations or implementation time prevent reliable PDF/DOCX processing. Manual profile creation and PDF generation remain mandatory.