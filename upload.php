<?php

// Handles file upload with basic checks and renaming.

function redirect($params = []){
    $qs = http_build_query($params);
    header("Location: index.php" . ($qs ? ("?".$qs) : ""));
    exit;
}

if(!isset($_FILES['upload'])){
    redirect(['uploaded' => 'No File']);
}

$file = $_FILES['upload'];
if($file['error'] !== UPLOAD_ERR_OK){
    redirect(['uploaded' => 'Upload error code '.$file['error']]);
}
$maxFileSize = 5 * 1024 * 1024;
if($file['size'] > $maxFileSize){
    redirect(['uploaded'=>'file too large (max 5MB)']);
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);
    $allowed = 
    [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'application/pdf' =>'pdf'
    ];

    if(!isset($allowed[$mime])){
        redirect(['uploaded'=> 'Invalid file type']);
    }
// Also check the extension against allowed list
$origName = $file['name'];
$ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
if(!in_array($ext, $allowed, true)){
    redirect(['uploaded' =>"Invalid extension"]);
}

// Create uploads dir if not exist
$uploadsDir = __DIR__ . '/uploads';
if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0775, true);

// Make a safe unique filename
$safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '-', pathinfo($origName, PATHINFO_FILENAME));
$unique = $safeBase . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];

$dest = $uploadsDir . '/' . $unique;
if (!move_uploaded_file($file['tmp_name'], $dest)) {
  redirect(['uploaded' => 'Failed to save file']);
}

redirect(['uploaded' => $unique]);