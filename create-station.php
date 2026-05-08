<?php

require_once "config.php";
require_once "helper.php";
$message = "";

$stmt = $pdo->query("SELECT * FROM genres");
$genres = $stmt->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION["user_id"] ?? 1;
    $upload = uploadImage("logo");
    $logo = $upload["logo"];
    $name = $_POST["name"] ?? "";
    $stream_url = $_POST["stream_url"] ?? "";
    $web_url = $_POST["web_url"] ?? "";
    $genre_id = $_POST["genre_id"] ?? "";

    $user_id = $_SESSION["user_id"] ?? 1;

    if (!empty($name) && !empty($stream_url) && !empty($genre_id)) {

        $stmt = $pdo->prepare("
            INSERT INTO stations
            INSERT INTO stations
            (logo, name, stream_url, web_url, genre_id, user_id, api_key)
            VALUES
            (:logo, :name, :stream_url, :genre_id, :user_id, :api_key)
        ");
        $api_key = bin2hex(random_bytes(16));
        $stmt->execute([
            "logo" => $logo,
            "name" => $name,
            "stream_url" => $stream_url,
            "web_url" => $web_url,
            "genre_id" => $genre_id,
            "user_id" => $user_id,
            "api_key" => $api_key
        ]);

        $message = "Station created!";
        header("Location: my-stations.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Station</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h1>Create Station</h1>

    <?php if($message): ?>

        <div class="alert alert-success">
            <?= $message ?>
        </div>

    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">

            <label class="form-label">
                Station Name
            </label>

            <input
                type="text"
                name="name"
                class="form-control"
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Stream URL
            </label>

            <input
                type="text"
                name="stream_url"
                class="form-control"
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Website URL
            </label>

            <input
                type="text"
                name="web_url"
                class="form-control"
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Genre
            </label>

            <select
                name="genre_id"
                class="form-control">

                <?php foreach($genres as $genre): ?>

                    <option value="<?= $genre["id"] ?>">
                        <?= $genre["name"] ?>
                    </option>

                <?php endforeach; ?>
        
            </select>


        </div>
        <div class="mb-3">

             <label class="form-label"> Logo </label>

             <input
                 type="file"
                 name="logo"
                 class="form-control">

        </div>

        <button class="btn btn-primary">
            Save
        </button>

    </form>

</div>

</body>
</html>