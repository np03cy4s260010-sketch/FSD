<?php
// Escapes a value before it is printed in HTML
function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Checks and saves the uploaded image. Returns the new file name,
// or null when no file was chosen or something went wrong.
function uploadImage(array &$errors): ?string
{
    $file = $_FILES['file'] ?? null;
    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. The maximum size is 2 MB.';
        return null;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }
    if ($errors) {
        return null; // do not save the file if other fields are wrong
    }

    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }
    return $name;
}

function removeImage(?string $name): void
{
    if (empty($name)) {
        return;
    }
    $path = __DIR__ . '/uploads/' . basename($name);
    if (is_file($path)) {
        unlink($path);
    }
}
