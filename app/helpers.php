<?php

function uploadImage($file) {
    $targetDir = "uploads/";
    $allowed = ['jpg','jpeg','png','webp'];

    if ($file['error'] === 4) {
        return null; // tidak upload gambar
    }

    $filename = $file['name'];
    $tmpName = $file['tmp_name'];
    $size = $file['size'];

    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        die("Format gambar tidak valid.");
    }

    if ($size > 2 * 1024 * 1024) {
        die("Ukuran gambar terlalu besar (max 2MB).");
    }

    $newName = time() . '_' . uniqid() . '.' . $ext;
    move_uploaded_file($tmpName, $targetDir . $newName);

    return $newName;
}