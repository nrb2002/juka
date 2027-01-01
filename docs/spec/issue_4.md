# Issue #4 — Job Matching & Email Notifications

**Priority:** High  
**Milestone:** Day 4  
**Project:** Juka

## Objective

Develop an automated matching system that compares candidate profiles with published job opportunities and sends relevant email notifications.

## 1. Matching algorithm

Implement a weighted compatibility scoring system.

| Criterion | Weight |
|---|---:|
| Skills | 40% |
| Professional experience | 20% |
| Education | 15% |
| Professional field | 15% |
| Languages | 5% |
| Location | 5% |
| **Total** | **100%** |

The matching score must range from 0 to 100%.

The algorithm must compare structured candidate profile information against structured job requirements.

Missing information must not automatically be treated as a successful match.

## 2. Matching threshold

- Minimum notification threshold: 60%.
- Scores below 60% must not trigger automatic notifications.
- Store matching results in MySQL.
- Prevent duplicate notifications for the same candidate and job.
- Recalculate matches when relevant candidate or job information changes.

## 3. Database structure

Create:

- `job_matches`
- `email_notifications`

Suggested match fields:

- `candidate_user_id`
- `job_id`
- `match_score`
- `match_status`
- `created_at`
- `updated_at`

Suggested notification fields:

- `user_id`
- `job_id`
- `notification_type`
- `status`
- `sent_at`
- `created_at`

Add appropriate unique constraints and indexes to prevent duplicate match records and improve performance.

## 4. Candidate dashboard

Display:

- Matched job opportunities.
- Compatibility percentage.
- Employer name.
- Job location.
- Job publication date.
- Link to the full job description.

## 5. Email notifications

When a qualifying match is identified:

- Send an email to the candidate.
- Include the job title.
- Include the employer name.
- Include the job location.
- Include the compatibility percentage.
- Include a link to the job posting.

Use French email templates.

## 6. Employer dashboard

Allow employers to:

- View candidates matching their job postings.
- See candidate compatibility percentages.
- Access authorized candidate profiles.
- Download candidate CVs where permitted.
- Contact candidates through their authorized contact information.

## 7. Background processing

Use Bluehost-compatible PHP scripts and cron jobs.

Do not require Node.js or a continuously running background server.

Implement logging and retry handling for failed email deliveries.

## 8. Privacy and security

- Candidates must control the visibility of their contact information.
- Employers must only access candidate information through authorized application workflows.
- Private CV files must not be publicly accessible through predictable URLs.
- Validate permissions on the server for every request.

## Acceptance Criteria

- The matching algorithm produces reproducible scores.
- Scores are calculated using the defined weights.
- Only matches at or above 60% trigger notifications.
- Duplicate notifications are prevented.
- Candidates can view their matching opportunities.
- Employers can view relevant candidates.
- Email delivery status is recorded.
- All matching and notification processes are compatible with Bluehost.

## Deliverable

A functional matching engine, candidate opportunity dashboard and automated email notification system.