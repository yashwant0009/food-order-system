<?php

function clean($data)
{
    return htmlspecialchars(trim($data));
}

function uploadImage($file, $folder)
{
    if ($file['error'] != 0) {
        return "";
    }

    $allowed = ['jpg','jpeg','png','webp'];

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowed)) {
        return false;
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        return false;
    }

    $newName = time() . "_" . uniqid() . "." . $extension;

    move_uploaded_file(
        $file['tmp_name'],
        "../../assets/uploads/$folder/" . $newName
    );

    return $newName;
}

function deleteImage($folder, $image)
{
    $path = "../../assets/uploads/$folder/" . $image;

    if(file_exists($path))
    {
        unlink($path);
    }
}

?>