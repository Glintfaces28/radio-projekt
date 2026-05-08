<?php

require_once "config.php";
require_once "helper.php";

$id = $_GET["id"] ?? null;

if ($id) {

    $stmt = $pdo->prepare("SELECT * FROM stations WHERE id = :id");

    $stmt->execute([
        "id" => $id
    ]);

    $station = $stmt->fetch();

    if ($station) {

        deleteOldLogo($station["logo"]);

        $stmt = $pdo->prepare("DELETE FROM stations WHERE id = :id");

        $stmt->execute([
            "id" => $id
        ]);
    }
}

header("Location: my-stations.php");

exit;