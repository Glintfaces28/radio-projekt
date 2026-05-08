<?php

require "config.php";

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];

    if (!empty($name)) {

        $stmt = $pdo->prepare("
            INSERT INTO genres
            (name)
            VALUES
            (?)
        ");

        $stmt->execute([$name]);

        $message = "Genre created!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Create Genre</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="container py-5">

    <h1 class="mb-4">
        Create Genre
    </h1>

    <?php if (!empty($message)) : ?>

        <div class="alert alert-success">

            <?= $message ?>

        </div>

    <?php endif; ?>

    <form method="post">

        <div class="mb-3">

            <label class="form-label">
                Genre Name
            </label>

            <input
                type="text"
                name="name"
                class="form-control"
            >

        </div>

        <button
            type="submit"
            class="btn btn-primary"
        >
            Save
        </button>

    </form>

</body>
</html>