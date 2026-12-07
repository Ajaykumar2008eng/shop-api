<?php
function save_image(array $file): string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) fail('Image upload failed');
    if ($file['size'] > 2 * 1024 * 1024) fail('Image must be 2 MB or smaller');

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($types[$mime])) fail('Only jpg, png or webp images are allowed');

    $dir = __DIR__ . '/../uploads';
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $name = bin2hex(random_bytes(8)) . '.' . $types[$mime];   // renamed, never the original name
    if (!move_uploaded_file($file['tmp_name'], "$dir/$name")) fail('Could not save the image', 500);
    return $name;
}

function delete_image(?string $name): void {
    if (!$name || preg_match('#^https?://#', $name)) return;
    $path = __DIR__ . '/../uploads/' . basename($name);
    if (is_file($path)) unlink($path);
}
