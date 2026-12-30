<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('candidate');

/**
 * Extract text recursively from PHPWord elements.
 */
function extractPhpWordText($element, ?SplObjectStorage $visited = null): string
{
    if ($visited === null) {
        $visited = new SplObjectStorage();
    }

    if (is_array($element) || $element instanceof Traversable) {
        $parts = [];

        foreach ($element as $child) {
            $text = extractPhpWordText($child, $visited);

            if ($text !== '') {
                $parts[] = $text;
            }
        }

        return implode("\n", $parts);
    }

    if (!is_object($element)) {
        return '';
    }

    if ($visited->contains($element)) {
        return '';
    }

    $visited->attach($element);

    // Text elements, links and similar objects.
    if (method_exists($element, 'getText')) {
        $value = $element->getText();

        if (is_string($value) && trim($value) !== '') {
            return trim($value);
        }
    }

    $parts = [];

    // Text objects used by titles and list items.
    if (method_exists($element, 'getTextObject')) {
        $textObject = $element->getTextObject();

        if ($textObject !== null) {
            $text = extractPhpWordText($textObject, $visited);

            if ($text !== '') {
                $parts[] = $text;
            }
        }
    }

    // Paragraphs, text runs, table cells and sections.
    foreach (['getElements', 'getRows', 'getCells'] as $method) {

        if (!method_exists($element, $method)) {
            continue;
        }

        $children = $element->$method();

        if (!is_iterable($children)) {
            continue;
        }

        foreach ($children as $child) {
            $text = extractPhpWordText($child, $visited);

            if ($text !== '') {
                $parts[] = $text;
            }
        }
    }

    return implode("\n", $parts);
}


// Only POST requests are accepted.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse([
        'success' => false,
        'message' => 'Méthode HTTP non autorisée.'
    ], 405);
}


// CSRF protection.
if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    jsonResponse([
        'success' => false,
        'message' => 'Jeton de sécurité invalide.'
    ], 403);
}


// Validate uploaded file.
if (
    !isset($_FILES['cv_file']) ||
    $_FILES['cv_file']['error'] !== UPLOAD_ERR_OK
) {
    jsonResponse([
        'success' => false,
        'message' => 'Veuillez sélectionner un fichier valide.'
    ], 422);
}

$file = $_FILES['cv_file'];

$maxSize = 5 * 1024 * 1024;

if ($file['size'] > $maxSize) {
    jsonResponse([
        'success' => false,
        'message' => 'Le fichier ne doit pas dépasser 5 Mo.'
    ], 422);
}

$extension = strtolower(
    pathinfo($file['name'], PATHINFO_EXTENSION)
);

if (!in_array($extension, ['pdf', 'docx'], true)) {
    jsonResponse([
        'success' => false,
        'message' => 'Seuls les fichiers PDF et DOCX sont acceptés.'
    ], 422);
}

if (!is_uploaded_file($file['tmp_name'])) {
    jsonResponse([
        'success' => false,
        'message' => 'Fichier envoyé invalide.'
    ], 422);
}


// Validate MIME type.
$mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

$allowedMimeTypes = [
    'pdf' => ['application/pdf'],
    'docx' => [
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/zip'
    ]
];

if (!in_array($mimeType, $allowedMimeTypes[$extension], true)) {
    jsonResponse([
        'success' => false,
        'message' => 'Le type réel du fichier ne correspond pas à son extension.'
    ], 422);
}


// Move file to a temporary location.
$temporaryDirectory = sys_get_temp_dir();

$tempPath = $temporaryDirectory . DIRECTORY_SEPARATOR
    . bin2hex(random_bytes(16)) . '.' . $extension;

if (!move_uploaded_file($file['tmp_name'], $tempPath)) {
    jsonResponse([
        'success' => false,
        'message' => 'Impossible de traiter le fichier envoyé.'
    ], 500);
}


// Prepare response.
$response = [
    'success' => false,
    'message' => 'Impossible de lire ce document. Vérifiez son format et son contenu.'
];

$statusCode = 500;

try {

    require_once __DIR__ . '/../../vendor/autoload.php';

    if ($extension === 'pdf') {

        // PDF extraction.
        $parser = new \Smalot\PdfParser\Parser();

        $document = $parser->parseFile($tempPath);

        $extractedText = $document->getText();
    } else {

        // Word DOCX extraction.
        $document = \PhpOffice\PhpWord\IOFactory::load($tempPath);

        $extractedParts = [];

        foreach ($document->getSections() as $section) {

            // Main section content.
            $sectionText = extractPhpWordText($section);

            if ($sectionText !== '') {
                $extractedParts[] = $sectionText;
            }

            // Headers.
            foreach ($section->getHeaders() as $header) {

                $headerText = extractPhpWordText($header);

                if ($headerText !== '') {
                    $extractedParts[] = $headerText;
                }
            }

            // Footers.
            foreach ($section->getFooters() as $footer) {

                $footerText = extractPhpWordText($footer);

                if ($footerText !== '') {
                    $extractedParts[] = $footerText;
                }
            }
        }

        $extractedText = implode("\n", $extractedParts);
    }

    $extractedText = trim($extractedText);

    if ($extractedText === '') {

        $response = [
            'success' => false,
            'message' => 'Aucun texte exploitable trouvé dans ce document.'
        ];

        $statusCode = 422;
    } else {

        $response = [
            'success' => true,
            'message' => 'Le CV a été analysé. Vérifiez les informations extraites avant de les enregistrer.',
            'extracted_text' => $extractedText
        ];

        $statusCode = 200;
    }
} catch (Throwable $e) {

    error_log('CV import error: ' . $e->getMessage());

    $response = [
        'success' => false,
        'message' => 'Impossible de lire ce document. Vérifiez son format et son contenu.'
    ];

    $statusCode = 500;
} finally {

    // Always delete the temporary file.
    if (is_file($tempPath)) {
        unlink($tempPath);
    }
}


// Send response after temporary file cleanup.
jsonResponse($response, $statusCode);
