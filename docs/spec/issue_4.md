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

## 9. Architecture fonctionnelle

Le système comportera quatre grandes parties :

### Profils des candidats

Compétences, expérience, formation, langues et localisation

### Moteur de matching

Comparaison des profils et des offres publiées

#### Candidats

Offres compatibles et notifications


#### Employeurs

Candidats compatibles et CV autorisés



### Service de notification email

Envoi, journalisation et nouvelles tentatives


## 10. 2. Algorithme de compatibilité
Nous conserverons exactement les pondérations de ton Issue.
Critère	Pondération
Compétences	40 %
Expérience professionnelle	20 %
Formation	15 %
Domaine professionnel	15 %
Langues	5 %
Localisation	5 %
Total	100 %
Méthode de calcul proposée
Chaque critère reçoit une note de 0 à 100.

Le score final est :
\[
S = \frac{\sum (N_i \times P_i)}{\sum P_i}
\]

Où :
- \(N_i\) représente la note du critère.
- \(P_i\) représente sa pondération.
Règle importante concernant les informations manquantes :
- Si une offre exige une compétence et que le candidat ne l'a pas renseignée, cette compétence ne sera pas considérée comme acquise.
- Si le candidat n'a pas renseigné son expérience, il ne recevra pas automatiquement les points d'expérience.
- Si une offre ne précise aucune exigence pour un critère, ce critère sera exclu du calcul et les autres pondérations seront normalisées.
- Une information manquante ne sera jamais assimilée à une correspondance positive.
Exemple de calcul
78,5 %
Exemple illustratif de compatibilité
- Compétences: 40%
- Expérience: 20%
- Formation: 15%
- Domaine professionnel: 15%
- Langues: 5%
- Localisation: 5%

Les chiffres sont uniquement un exemple de présentation du calcul.

Seuil de notification : 60 %
- Score inférieur à 60 % : aucune notification automatique.
- Score égal ou supérieur à 60 % : correspondance qualifiée.
- Les scores seront enregistrés en base de données pour éviter de recalculer inutilement les mêmes correspondances.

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