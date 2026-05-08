<?php

require_once "config.php";
require_once "helper.php";

$id = $_GET["id"] ?? null;

$stmt = $pdo->prepare("SELECT * FROM stations WHERE id = :id");
$stmt->execute([
    "id" => $id
]);

$station = $stmt->fetch();

$stmt = $pdo->query("SELECT * FROM genres");
$genres = $stmt->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"] ?? "";
    $stream_url = $_POST["stream_url"] ?? "";
    $genre_id = $_POST["genre_id"] ?? "";

    $logo = $station["logo"];

    if (!empty($_FILES["logo"]["name"])) {

        $upload = uploadImage("logo");
        $logo = $upload["logo"];
    }

    $stmt = $pdo->prepare("
        UPDATE stations
        SET
            logo = :logo,
            name = :name,
            stream_url = :stream_url,
            genre_id = :genre_id
        WHERE id = :id
    ");

    $stmt->execute([
        "logo" => $logo,
        "name" => $name,
        "stream_url" => $stream_url,
        "genre_id" => $genre_id,
        "id" => $id
    ]);

    header("Location: my-stations.php");
    exit;
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Station</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h1>Edit Station</h1>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">

            <label class="form-label">
                Station Name
            </label>

            <input
                type="text"
                name="name"
                class="form-control"
                value="<?= $station["name"] ?>"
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
                value="<?= $station["stream_url"] ?>"
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Genre
            </label>

            <select
                name="genre_id"
                class="form-control"
            >

                <?php foreach($genres as $genre): ?>

                    <option
                        value="<?= $genre["id"] ?>"
                    >

                        <?= $genre["name"] ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Logo
            </label>

            <input
                type="file"
                name="logo"
                class="form-control"
            >

        </div>

        <button class="btn btn-primary">
            Update
        </button>

    </form>

</div>

</body>
</html>