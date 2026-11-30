<?php
const MAX_UPLOAD_BYTES = 5 * 1024 * 1024;

function save_uploaded_image(string $field): array {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    $f = $_FILES[$field];

    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) {
        return [null, 'The image is too large.'];
    }
    if ($f['error'] !== UPLOAD_ERR_OK) {
        return [null, 'The upload failed. Please try again.'];
    }
    if ($f['size'] > MAX_UPLOAD_BYTES) {
        return [null, 'The image is larger than 5 MB.'];
    }

  
    $mime    = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) {
        return [null, 'Only JPG, PNG or WebP images are allowed.'];
    }
    if (@getimagesize($f['tmp_name']) === false) {
        return [null, 'The file is not a valid image.'];
    }

    $dir = dirname(__DIR__, 2) . '/assets/uploads';
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        return [null, 'Could not create the uploads folder.'];
    }

    
    $name = bin2hex(random_bytes(10)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) {
        return [null, 'Could not save the image.'];
    }

    return ['assets/uploads/' . $name, null];
}

function delete_old_upload(?string $path): void {
    if ($path && str_starts_with($path, 'assets/uploads/') && !str_contains($path, '..')) {
        $full = dirname(__DIR__, 2) . '/' . $path;
        if (is_file($full)) {
            @unlink($full);
        }
    }
}