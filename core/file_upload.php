<?php
/**
 * Core File Upload Helper
 * Handles secure image uploads with validation for size, type, MIME, and directory creation.
 */

/**
 * Upload an image file securely.
 *
 * @param array $file        The $_FILES entry for the uploaded file.
 * @param string $targetDir  Destination directory (relative to project root, e.g., 'assets/uploads/dokumentasi/')
 * @param int $maxSize       Maximum file size in bytes (default 5MB).
 * @param array $allowedExt  Allowed file extensions (lowercase, without dot).
 * @return array             ['success'=>bool, 'message'=>string, 'filename'=>string|null]
 */
function uploadImage(array $file, string $targetDir, int $maxSize = 5242880, array $allowedExt = ['jpg','jpeg','png','gif','webp']): array {
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success'=>false, 'message'=>'Upload error code: ' . $file['error'], 'filename'=>null];
    }

    // Validate file size
    if ($file['size'] > $maxSize) {
        return ['success'=>false, 'message'=>'File exceeds maximum size of '.($maxSize/1024/1024).' MB.', 'filename'=>null];
    }

    // Validate extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        return ['success'=>false, 'message'=>'Invalid file extension. Allowed: '.implode(', ', $allowedExt), 'filename'=>null];
    }

    // Validate MIME type using finfo
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    $allowedMime = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp'
    ];
    if (!in_array($mime, $allowedMime, true)) {
        return ['success'=>false, 'message'=>'Invalid MIME type: '.$mime, 'filename'=>null];
    }

    // Ensure target directory exists
    $fullPath = __DIR__ . '/../' . $targetDir; // relative to project root
    if (!is_dir($fullPath)) {
        if (!mkdir($fullPath, 0755, true)) {
            return ['success'=>false, 'message'=>'Failed to create upload directory.', 'filename'=>null];
        }
        // Create .htaccess to block script execution
        $htaccess = $fullPath . '/.htaccess';
        file_put_contents($htaccess, "<FilesMatch \"\.php$\">
    Order Allow,Deny
    Deny from all
</FilesMatch>\n<FilesMatch \"\.(js|html|htm)$\">
    Order Allow,Deny
    Deny from all
</FilesMatch>");
    }

    // Generate unique filename
    $uniqueName = uniqid('img_', true) . '.' . $ext;
    $dest = $fullPath . '/' . $uniqueName;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['success'=>false, 'message'=>'Failed to move uploaded file.', 'filename'=>null];
    }

    // Return relative path for storage in DB
    $relativePath = $targetDir . $uniqueName;
    return ['success'=>true, 'message'=>'Upload successful.', 'filename'=>$relativePath];
}

/**
 * Delete an uploaded file safely.
 *
 * @param string $filepath Relative path stored in DB (e.g., 'assets/uploads/dokumentasi/img_12345.jpg')
 * @return bool True on success or if file does not exist.
 */
function deleteUploadedFile(string $filepath): bool {
    $fullPath = __DIR__ . '/../' . $filepath;
    if (is_file($fullPath)) {
        return unlink($fullPath);
    }
    return true; // file already gone
}
?>
