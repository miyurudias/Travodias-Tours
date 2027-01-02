<?php
defined('SITE_READY') || exit;
function savePhoto(string $existing): string {
    $file = $_FILES['image'] ?? [];
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) return $existing;
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']) || $file['size'] > 5*1024*1024) {
        failRequest(422, 'Please use an image up to 5 MB.');
    }
    $info = @getimagesize($file['tmp_name']);
    $types = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!$info || !isset($types[$mime]) || $info['mime'] !== $mime || $info[0]*$info[1] > 24000000) {
        failRequest(422, 'Use a valid JPEG, PNG or WebP up to 24 megapixels.');
    }
    $dir = dirname(__DIR__).'/assets/uploads';
    if (!is_dir($dir) && !mkdir($dir,0755,true)) failRequest(500, 'Upload unavailable.');
    $name = bin2hex(random_bytes(16)).'.'.$types[$mime];
    if (!move_uploaded_file($file['tmp_name'], "$dir/$name")) failRequest(500, 'Upload failed.');
    return 'assets/uploads/'.$name;
}
