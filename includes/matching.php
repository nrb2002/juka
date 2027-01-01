 <?php

/**
 * Juka - Job Matching Engine
 *
 * Calculates the compatibility score between
 * a candidate and a published job.
 *
 * Matching weights:
 * Skills       : 40%
 * Experience   : 20%
 * Education    : 15%
 * Field        : 15%
 * Languages    :  5%
 * Location     :  5%
 *
 * Missing candidate information never produces
 * a positive score.
 *
 * Criteria not required by the job are excluded
 * and the remaining weights are normalized.
 */


/**
 * Normalize text for comparisons.
 */
function jukaNormalizeMatchText(?string $value): string
{
    if ($value === null) {
        return '';
    }

    $value = trim(mb_strtolower($value, 'UTF-8'));

    if ($value === '') {
        return '';
    }

    if (function_exists('iconv')) {
        $converted = iconv(
            'UTF-8',
            'ASCII//TRANSLIT//IGNORE',
            $value
        );

        if ($converted !== false) {
            $value = $converted;
        }
    }

    $value = preg_replace('/[^a-z0-9\s]/', ' ', $value);
    $value = preg_replace('/\s+/', ' ', $value);

    return trim($value);
}


/**
 * Calculate text similarity using token overlap.
 *
 * Returns a score between 0 and 100.
 */
function jukaMatchTextSimilarity(
    ?string $first,
    ?string $second
): float {

    $first = jukaNormalizeMatchText($first);
    $second = jukaNormalizeMatchText($second);

    if ($first === '' || $second === '') {
        return 0.0;
    }

    if ($first === $second) {
        return 100.0;
    }

    $firstWords = array_unique(explode(' ', $first));
    $secondWords = array_unique(explode(' ', $second));

    $firstWords = array_filter($firstWords, function ($word) {
        return mb_strlen($word) > 2;
    });

    $secondWords = array_filter($secondWords, function ($word) {
        return mb_strlen($word) > 2;
    });

    if (empty($firstWords) || empty($secondWords)) {
        return 0.0;
    }

    $intersection = array_intersect(
        $firstWords,
        $secondWords
    );

    $union = array_unique(
        array_merge($firstWords, $secondWords)
    );

    if (empty($union)) {
        return 0.0;
    }

    return round(
        (count($intersection) / count($union)) * 100,
        2
    );
}


/**
 * Return the numeric level of an education qualification.
 */
function jukaEducationLevel(?string $level): int
{
    $level = jukaNormalizeMatchText($level);

    if ($level === '') {
        return 0;
    }

    if (
        str_contains($level, 'doctorat') ||
        str_contains($level, 'phd') ||
        str_contains($level, 'doctor')
    ) {
        return 6;
    }

    if (
        str_contains($level, 'master') ||
        str_contains($level, 'mba')
    ) {
        return 5;
    }

    if (
        str_contains($level, 'licence') ||
        str_contains($level, 'bachelor')
    ) {
        return 4;
    }

    if (
        str_contains($level, 'graduat') ||
        str_contains($level, 'associate')
    ) {
        return 3;
    }

    if (
        str_contains($level, 'secondaire') ||
        str_contains($level, 'etat') ||
        str_contains($level, 'high school')
    ) {
        return 2;
    }

    if (
        str_contains($level, 'certificat') ||
        str_contains($level, 'certificate') ||
        str_contains($level, 'diploma')
    ) {
        return 1;
    }

    return 0;
}


/**
 * Return a numeric language proficiency level.
 */
function jukaLanguageLevel(?string $level): int
{
    $level = jukaNormalizeMatchText($level);

    if ($level === '') {
        return 0;
    }

    if (
        str_contains($level, 'native') ||
        str_contains($level, 'maternel') ||
        str_contains($level, 'courant') ||
        str_contains($level, 'fluent') ||
        str_contains($level, 'c2')
    ) {
        return 5;
    }

    if (
        str_contains($level, 'avance') ||
        str_contains($level, 'advanced') ||
        str_contains($level, 'c1')
    ) {
        return 4;
    }

    if (
        str_contains($level, 'intermediaire') ||
        str_contains($level, 'intermediate') ||
        str_contains($level, 'b2') ||
        str_contains($level, 'b1')
    ) {
        return 3;
    }

    if (
        str_contains($level, 'elementaire') ||
        str_contains($level, 'basic') ||
        str_contains($level, 'a2')
    ) {
        return 2;
    }

    if (
        str_contains($level, 'debutant') ||
        str_contains($level, 'beginner') ||
        str_contains($level, 'a1')
    ) {
        return 1;
    }

    return 0;
}


/**
 * Calculate skills score.
 */
function jukaCalculateSkillsScore(
    array $candidateSkills,
    array $jobSkills
): float {

    if (empty($jobSkills)) {
        return 0.0;
    }

    $candidateSkillNames = [];

    foreach ($candidateSkills as $skill) {
        $candidateSkillNames[] = jukaNormalizeMatchText(
            $skill['skill_name'] ?? ''
        );
    }

    $matched = 0;

    foreach ($jobSkills as $jobSkill) {

        $requiredSkill = jukaNormalizeMatchText(
            $jobSkill['skill_name'] ?? ''
        );

        if (
            $requiredSkill !== '' &&
            in_array($requiredSkill, $candidateSkillNames, true)
        ) {
            $matched++;
        }
    }

    return round(
        ($matched / count($jobSkills)) * 100,
        2
    );
}


/**
 * Calculate professional experience score.
 */
function jukaCalculateExperienceScore(
    ?int $candidateExperience,
    ?int $requiredExperience
): float {

    if ($requiredExperience === null || $requiredExperience <= 0) {
        return 0.0;
    }

    if ($candidateExperience === null) {
        return 0.0;
    }

    return round(
        min($candidateExperience / $requiredExperience, 1) * 100,
        2
    );
}


/**
 * Calculate education score.
 */
function jukaCalculateEducationScore(
    array $candidateEducation,
    ?string $requiredEducation
): float {

    if (
        $requiredEducation === null ||
        trim($requiredEducation) === ''
    ) {
        return 0.0;
    }

    $requiredLevel = jukaEducationLevel($requiredEducation);

    $bestScore = 0.0;

    foreach ($candidateEducation as $education) {

        $degree = $education['degree'] ?? '';

        if (trim($degree) === '') {
            continue;
        }

        $candidateLevel = jukaEducationLevel($degree);

        if ($requiredLevel > 0 && $candidateLevel > 0) {

            $score = min(
                ($candidateLevel / $requiredLevel) * 100,
                100
            );

        } else {

            $score = jukaMatchTextSimilarity(
                $degree,
                $requiredEducation
            );
        }

        $bestScore = max($bestScore, $score);
    }

    return round($bestScore, 2);
}


/**
 * Calculate professional field score.
 */
function jukaCalculateFieldScore(
    array $candidate,
    array $preferences,
    array $experiences,
    array $education,
    string $jobTitle,
    string $industry
): float {

    $candidateFields = [];

    if (!empty($candidate['professional_title'])) {
        $candidateFields[] = $candidate['professional_title'];
    }

    if (!empty($preferences['desired_position'])) {
        $candidateFields[] = $preferences['desired_position'];
    }

    foreach ($experiences as $experience) {
        if (!empty($experience['job_title'])) {
            $candidateFields[] = $experience['job_title'];
        }
    }

    foreach ($education as $item) {
        if (!empty($item['field_of_study'])) {
            $candidateFields[] = $item['field_of_study'];
        }
    }

    if (empty($candidateFields)) {
        return 0.0;
    }

    $bestScore = 0.0;

    foreach ($candidateFields as $field) {

        $titleScore = jukaMatchTextSimilarity(
            $field,
            $jobTitle
        );

        $industryScore = jukaMatchTextSimilarity(
            $field,
            $industry
        );

        $bestScore = max(
            $bestScore,
            $titleScore,
            $industryScore
        );
    }

    return round($bestScore, 2);
}


/**
 * Calculate language score.
 */
function jukaCalculateLanguagesScore(
    array $candidateLanguages,
    array $jobLanguages
): float {

    if (empty($jobLanguages)) {
        return 0.0;
    }

    $totalScore = 0.0;

    foreach ($jobLanguages as $requiredLanguage) {

        $requiredName = jukaNormalizeMatchText(
            $requiredLanguage['language_name'] ?? ''
        );

        $requiredLevel = $requiredLanguage['proficiency'] ?? null;

        $bestScore = 0.0;

        foreach ($candidateLanguages as $candidateLanguage) {

            $candidateName = jukaNormalizeMatchText(
                $candidateLanguage['language_name'] ?? ''
            );

            if (
                $requiredName === '' ||
                $candidateName !== $requiredName
            ) {
                continue;
            }

            if (
                $requiredLevel === null ||
                trim($requiredLevel) === ''
            ) {
                $bestScore = 100.0;
                break;
            }

            $candidateLevel = jukaLanguageLevel(
                $candidateLanguage['proficiency'] ?? null
            );

            $requiredLevelValue = jukaLanguageLevel(
                $requiredLevel
            );

            if ($requiredLevelValue > 0 && $candidateLevel > 0) {

                $bestScore = max(
                    $bestScore,
                    min(
                        ($candidateLevel / $requiredLevelValue) * 100,
                        100
                    )
                );
            }
        }

        $totalScore += $bestScore;
    }

    return round(
        $totalScore / count($jobLanguages),
        2
    );
}


/**
 * Calculate location score.
 */
function jukaCalculateLocationScore(
    ?string $candidateProvince,
    ?string $candidateCity,
    ?string $jobProvince,
    ?string $jobCity,
    string $workMode
): float {

    if ($workMode === 'Remote') {
        return 100.0;
    }

    if (
        empty($candidateProvince) ||
        empty($jobProvince) ||
        empty($candidateCity) ||
        empty($jobCity)
    ) {
        return 0.0;
    }

    $candidateProvince = jukaNormalizeMatchText(
        $candidateProvince
    );

    $jobProvince = jukaNormalizeMatchText(
        $jobProvince
    );

    $candidateCity = jukaNormalizeMatchText(
        $candidateCity
    );

    $jobCity = jukaNormalizeMatchText(
        $jobCity
    );

    if (
        $candidateProvince === $jobProvince &&
        $candidateCity === $jobCity
    ) {
        return 100.0;
    }

    if ($candidateProvince === $jobProvince) {
        return 70.0;
    }

    return 0.0;
}


/**
 * Calculate complete candidate/job compatibility.
 *
 * Returns:
 * - overall score
 * - six individual scores
 * - qualification status
 * - algorithm version
 *
 * This function does not save anything to the database.
 */
function calculateJobMatch(
    PDO $pdo,
    int $candidateUserId,
    int $jobId
): array {

    if ($candidateUserId <= 0 || $jobId <= 0) {
        throw new InvalidArgumentException(
            'Invalid candidate or job ID.'
        );
    }

    // Candidate profile
    $stmt = $pdo->prepare("
        SELECT *
        FROM candidate_profiles
        WHERE user_id = :user_id
        LIMIT 1
    ");

    $stmt->execute([
        'user_id' => $candidateUserId
    ]);

    $candidate = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$candidate) {
        throw new RuntimeException(
            'Candidate profile not found.'
        );
    }

    // Candidate preferences
    $stmt = $pdo->prepare("
        SELECT *
        FROM candidate_preferences
        WHERE user_id = :user_id
        LIMIT 1
    ");

    $stmt->execute([
        'user_id' => $candidateUserId
    ]);

    $preferences = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    // Job and employer information
    $stmt = $pdo->prepare("
        SELECT
            j.*,
            ep.industry
        FROM jobs j
        INNER JOIN employer_profiles ep
            ON ep.id = j.employer_profile_id
        WHERE j.id = :job_id
          AND j.status = 'published'
        LIMIT 1
    ");

    $stmt->execute([
        'job_id' => $jobId
    ]);

    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$job) {
        throw new RuntimeException(
            'Published job not found.'
        );
    }

    // Candidate skills
    $stmt = $pdo->prepare("
        SELECT skill_name
        FROM candidate_skills
        WHERE user_id = :user_id
    ");

    $stmt->execute([
        'user_id' => $candidateUserId
    ]);

    $candidateSkills = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Job skills
    $stmt = $pdo->prepare("
        SELECT skill_name
        FROM job_skills
        WHERE job_id = :job_id
    ");

    $stmt->execute([
        'job_id' => $jobId
    ]);

    $jobSkills = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Candidate education
    $stmt = $pdo->prepare("
        SELECT degree, field_of_study
        FROM candidate_education
        WHERE user_id = :user_id
    ");

    $stmt->execute([
        'user_id' => $candidateUserId
    ]);

    $candidateEducation = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Candidate experience
    $stmt = $pdo->prepare("
        SELECT job_title
        FROM candidate_experience
        WHERE user_id = :user_id
    ");

    $stmt->execute([
        'user_id' => $candidateUserId
    ]);

    $candidateExperiences = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Candidate languages
    $stmt = $pdo->prepare("
        SELECT language_name, proficiency
        FROM candidate_languages
        WHERE user_id = :user_id
    ");

    $stmt->execute([
        'user_id' => $candidateUserId
    ]);

    $candidateLanguages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Job languages
    $stmt = $pdo->prepare("
        SELECT language_name, proficiency
        FROM job_languages
        WHERE job_id = :job_id
    ");

    $stmt->execute([
        'job_id' => $jobId
    ]);

    $jobLanguages = $stmt->fetchAll(PDO::FETCH_ASSOC);


    // Calculate individual scores

    $scores = [
        'skills' => null,
        'experience' => null,
        'education' => null,
        'field' => null,
        'languages' => null,
        'location' => null
    ];

    $weights = [
        'skills' => 40,
        'experience' => 20,
        'education' => 15,
        'field' => 15,
        'languages' => 5,
        'location' => 5
    ];


    // Skills: applicable only when the job requires skills.
    if (!empty($jobSkills)) {

        $scores['skills'] = jukaCalculateSkillsScore(
            $candidateSkills,
            $jobSkills
        );
    }


    // Experience: applicable when minimum experience is specified.
    if (
        $job['minimum_experience'] !== null &&
        (int) $job['minimum_experience'] > 0
    ) {

        $scores['experience'] = jukaCalculateExperienceScore(
            $candidate['years_experience'] !== null
                ? (int) $candidate['years_experience']
                : null,
            (int) $job['minimum_experience']
        );
    }


    // Education: applicable when education is specified.
    if (!empty($job['education_level'])) {

        $scores['education'] = jukaCalculateEducationScore(
            $candidateEducation,
            $job['education_level']
        );
    }


    // Professional field: always applicable.
    $scores['field'] = jukaCalculateFieldScore(
        $candidate,
        $preferences,
        $candidateExperiences,
        $candidateEducation,
        $job['job_title'],
        $job['industry']
    );


    // Languages: applicable when languages are required.
    if (!empty($jobLanguages)) {

        $scores['languages'] = jukaCalculateLanguagesScore(
            $candidateLanguages,
            $jobLanguages
        );
    }


    // Location: always applicable.
    $candidateProvince = $preferences['preferred_province']
        ?? null;

    $candidateCity = $preferences['preferred_city']
        ?? null;

    if (empty($candidateProvince)) {
        $candidateProvince = $candidate['province'] ?? null;
    }

    if (empty($candidateCity)) {
        $candidateCity = $candidate['city'] ?? null;
    }

    $scores['location'] = jukaCalculateLocationScore(
        $candidateProvince,
        $candidateCity,
        $job['province'],
        $job['city'],
        $job['work_mode']
    );


    // Calculate normalized weighted score.
    $weightedTotal = 0.0;
    $applicableWeight = 0;

    foreach ($scores as $criterion => $score) {

        if ($score === null) {
            continue;
        }

        $weight = $weights[$criterion];

        $weightedTotal += $score * $weight;
        $applicableWeight += $weight;
    }

    $overallScore = 0.0;

    if ($applicableWeight > 0) {

        $overallScore = round(
            $weightedTotal / $applicableWeight,
            2
        );
    }

    return [
        'candidate_user_id' => $candidateUserId,
        'job_id' => $jobId,

        'match_score' => $overallScore,

        'skills_score' => $scores['skills'],
        'experience_score' => $scores['experience'],
        'education_score' => $scores['education'],
        'field_score' => $scores['field'],
        'languages_score' => $scores['languages'],
        'location_score' => $scores['location'],

        'applicable_weight' => $applicableWeight,

        'match_status' => $overallScore >= 60
            ? 'qualified'
            : 'not_qualified',

        'algorithm_version' => '1.0'
    ];
}
