<?php
require_once "config.php";

$stmt = $pdo->prepare("
    SELECT stations.*, genres.name AS genre_name
    FROM stations
    LEFT JOIN genres
    ON stations.genre_id = genres.id
");

$stmt->execute();

$stations = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>My Stations</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">

    <div class="container-fluid">

        <a class="navbar-brand" href="#">
            Radio Platform
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div
            class="collapse navbar-collapse"
            id="navbarNav"
        >

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="dashboard.php"
                    >
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="create-station.php"
                    >
                        Add Station
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="my-stations.php"
                    >
                        My Stations
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link text-danger"
                        href="logout.php"
                    >
                        Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<div class="container mt-5">

    <h1>My Stations</h1>
    <div class="table-responsive">
    <table class="table table-dark table-striped mt-4">

        <tr>
            <th>ID</th>
            <th>Logo</th>
            <th>Name</th>
            <th>Genre</th>
            <th>Stream URL</th>
            <th>Embed Code</th>
            <th>Web URL</th>
            <th>Action</th>
                        
        </tr>

       <?php foreach($stations as $station): ?>

       <tr>

            <td>
                <?= $station["id"] ?>
            </td>

            <td>
                <img
                    src="uploads/<?= $station['logo'] ?>"
                    width="80"
                >
            </td>

            <td>
                <?= $station["name"] ?>
            </td>

            <td>
                <?= $station["genre_name"] ?>
            </td>

            <td>
                <audio controls style="width:180px; height:30px;">

                    <source src="<?= $station['stream_url'] ?>" type="audio/mpeg">

                </audio>
            </td>
            <td>

            <textarea
            id="embed<?= $station['id'] ?>"
            class="form-control"
            rows="4"
            style="width:80px;"
            readonly>

            <iframe
            src="http://localhost/radio-projekt/player.php?api_key=<?= $station["api_key"] ?>"
            width="300"
            height="250">
            </iframe>

            </textarea>

            <button
            class="btn btn-success btn-sm mt-2"
            onclick="copyEmbed('embed<?= $station['id'] ?>')">
            Copy
            </button>

           

            </td>

            <td>

                <a
                    href="<?= $station["web_url"] ?>"
                    target="_blank"
                    class="btn btn-light btn-sm"
                >
                    Visit
                </a>

            </td>

            <td>
                <a href="edit-station.php?id=<?= $station["id"] ?>"
                class="btn btn-primary btn-sm me-2">
                Edit
                </a>

                <a href="delete-station.php?id=<?= $station["id"] ?>"
                class="btn btn-danger btn-sm">
                Delete
                </a>


            </td>

        </tr>

        <?php endforeach; ?>


    </table>
    </div>

</div>
<script>
function copyEmbed(id) {

    let text = document.getElementById(id);

    text.select();
    text.setSelectionRange(0, 99999);

    navigator.clipboard.writeText(text.value);

    alert("Embed code copied!");

}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>