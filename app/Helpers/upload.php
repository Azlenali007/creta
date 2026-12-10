<?php
function handle_file_upload(array $file, string $destinationDir): ?string {
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $allowed = ['jpg', 'jpeg', 'png', 'svg', 'gif', 'webp'];
    if (!in_array(strtolower($ext), $allowed)) {
        return null;
    }

    $fileName = uniqid('img_', true) . '.' . $ext;
    $targetPath = __DIR__ . '/../../public/uploads/' . $destinationDir . '/' . $fileName;
    
    $dir = dirname($targetPath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return '/public/uploads/' . $destinationDir . '/' . $fileName;
    }

    return null;
}
