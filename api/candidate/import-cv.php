<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('candidate');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse([
        'success' => false,
        'message' => 'Méthode HTTP non autorisée.'
    ], 405);
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    jsonResponse([
        'success' => false,
        'message' => 'Jeton de sécurité invalide.'
    ], 403);
}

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

$temporaryDirectory = sys_get_temp_dir();

$tempPath = $temporaryDirectory . DIRECTORY_SEPARATOR
    . bin2hex(random_bytes(16)) . '.' . $extension;

if (!move_uploaded_file($file['tmp_name'], $tempPath)) {
    jsonResponse([
        'success' => false,
        'message' => 'Impossible de traiter le fichier envoyé.'
    ], 500);
}

try {

    require_once __DIR__ . '/../../vendor/autoload.php';

    if ($extension === 'pdf') {

        $parser = new \Smalot\PdfParser\Parser();

        $document = $parser->parseFile($tempPath);

        $extractedText = $document->getText();
    } else {

        $document = \PhpOffice\PhpWord\IOFactory::load($tempPath);

        $extractedText = '';

        foreach ($document->getSections() as $section) {
            foreach ($section->getElements() as $element) {

                if (method_exists($element, 'getText')) {
                    $extractedText .= $element->getText() . "\n";
                }
            }
        }
    }

    $extractedText = trim($extractedText);

    if ($extractedText === '') {
        jsonResponse([
            'success' => false,
            'message' => 'Aucun texte exploitable trouvé dans ce document.'
        ], 422);
    }

    jsonResponse([
        'success' => true,
        'message' => 'Le CV a été analysé. Vérifiez les informations extraites avant de les enregistrer.',
        'extracted_text' => $extractedText
    ]);
} catch (Throwable $e) {

    error_log('CV import error: ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Impossible de lire ce document. Vérifiez son format et son contenu.'
    ], 500);
} finally {

    if (is_file($tempPath)) {
        unlink($tempPath);
    }
}
