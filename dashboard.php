<?php

require "config.php";
if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("
    SELECT * FROM stations
");

$stations = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Dashboard</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="container py-5">

    <h1>
    Dashboard
    </h1>

    <a href="register.php" class="btn btn-primary">
        Register
    </a>

    <a href="login.php" class="btn btn-success">
        Login
    </a>

    <a href="logout.php" class="btn btn-danger">
        Logout
    </a>

    <br><br>

    <div class="alert alert-success">
        You are logged in!
        <br><br>

    <a href="create-station.php" class="btn btn-primary">
        Add Station
    </a>

    <a href="my-stations.php" class="btn btn-success">
        My Stations
    </a>

    <a href="create-genre.php" class="btn btn-warning">
        Genres
    </a>

    
    </div>
</body>
</html>