<?php

require_once "config.php";

$api_key = $_GET["api_key"] ?? null;

if (!$api_key) {
    die("No API key");
}

$stmt = $pdo->prepare("
    SELECT * FROM stations
    WHERE api_key = :api_key
");

$stmt->execute([
    "api_key" => $api_key
]);

$station = $stmt->fetch();

if (!$station) {
    die("Invalid API key");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $station["name"] ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white p-4">

    <div class="card bg-secondary text-white p-3">

        <h2><?= $station["name"] ?></h2>

        <img
            src="uploads/<?= $station["logo"] ?>"
            width="200"
            class="mb-3"
        >

        <audio controls autoplay style="width:100%;">
            <source src="<?= $station["stream_url"] ?>" type="audio/mpeg">
        </audio>

    </div>

</body>

</html>