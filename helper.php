<?php

function uploadImage($inputName)
{
    if (!isset($_FILES[$inputName])) {

        return [
            "logo" => null,
            "error" => "No file uploaded"
        ];
    }

    $file = $_FILES[$inputName];

    $fileName = time() . "_" . $file["name"];

    $uploadPath = "uploads/" . $fileName;

    move_uploaded_file(
        $file["tmp_name"],
        $uploadPath
    );

    return [
        "logo" => $fileName,
        "error" => ""
    ];
}
function deleteOldLogo(string $logoName)
{
    $filePath = "uploads/" . $logoName;

    if (file_exists($filePath)) {
        unlink($filePath);
    }
}